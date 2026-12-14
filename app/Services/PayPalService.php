<?php

namespace App\Services;

use App\Exceptions\PayPalUnavailable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * PayPal Orders v2 client.
 *
 * HOCAN's PayPal account settles in USD: PayPal does not list KES as a
 * supported currency, so every order is created in the configured currency
 * (USD) and the donation row records that currency, not KES.
 */
class PayPalService
{
    protected string $clientId;

    protected string $clientSecret;

    protected string $baseUrl;

    public function __construct()
    {
        $this->clientId = (string) config('services.paypal.client_id');
        $this->clientSecret = (string) config('services.paypal.client_secret');

        $this->baseUrl = config('services.paypal.mode') === 'live'
            ? 'https://api-m.paypal.com'
            : 'https://api-m.sandbox.paypal.com';
    }

    public function isConfigured(): bool
    {
        return $this->clientId !== '' && $this->clientSecret !== '';
    }

    /**
     * Configured and switched on. A deactivated PayPal account keeps its REST
     * credentials working, so credentials alone do not mean it can take money.
     */
    public function isEnabled(): bool
    {
        return $this->isConfigured() && (bool) config('services.paypal.enabled', true);
    }

    public function currency(): string
    {
        return (string) config('services.paypal.currency', 'USD');
    }

    /**
     * The public client ID the browser SDK needs. Never the secret.
     */
    public function clientId(): string
    {
        return $this->clientId;
    }

    /**
     * OAuth2 client-credentials token, cached until shortly before it expires.
     */
    public function accessToken(): string
    {
        $cacheKey = 'paypal:token:'.md5($this->clientId.$this->baseUrl);

        return (string) Cache::remember($cacheKey, 300, function (): string {
            $response = Http::asForm()
                ->withBasicAuth($this->clientId, $this->clientSecret)
                ->post($this->baseUrl.'/v1/oauth2/token', [
                    'grant_type' => 'client_credentials',
                ]);

            if (! $response->successful()) {
                Log::error('PayPal token request failed', [
                    'status' => $response->status(),
                    'body' => substr($response->body(), 0, 500),
                ]);

                throw new \RuntimeException('Unable to authenticate with PayPal.');
            }

            return (string) $response->json('access_token');
        });
    }

    /**
     * Create an order the browser can open in the PayPal popup.
     *
     * @return array<string, mixed>
     */
    public function createOrder(string $reference, string $amount, string $description): array
    {
        $response = Http::withToken($this->accessToken())
            ->acceptJson()
            ->post($this->baseUrl.'/v2/checkout/orders', [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'reference_id' => $reference,
                    'custom_id' => $reference,
                    'description' => mb_substr($description, 0, 127),
                    'amount' => [
                        'currency_code' => $this->currency(),
                        'value' => $amount,
                    ],
                ]],
                'application_context' => [
                    'brand_name' => 'HOCAN',
                    'shipping_preference' => 'NO_SHIPPING',
                    'user_action' => 'PAY_NOW',
                ],
            ]);

        if (! $response->successful()) {
            $error = (array) $response->json();
            $issue = (string) data_get($error, 'details.0.issue', '');
            $debugId = (string) ($error['debug_id'] ?? '');

            Log::error('PayPal order creation failed', [
                'status' => $response->status(),
                'issue' => $issue,
                'debug_id' => $debugId,
                'body' => substr($response->body(), 0, 800),
            ]);

            // The account itself is limited (verification, documents, receiving
            // limits). Nothing about the donor's card is wrong, so say so.
            if ($issue === 'PAYEE_ACCOUNT_RESTRICTED' || $issue === 'PAYEE_ACCOUNT_LOCKED') {
                throw new PayPalUnavailable(
                    'PayPal is not accepting donations right now. Please use M-Pesa, or try again later.',
                    'PAYEE_ACCOUNT_RESTRICTED: '.$debugId
                );
            }

            throw new \RuntimeException('Unable to start the PayPal payment.');
        }

        return (array) $response->json();
    }

    /**
     * Capture an approved order. This is the only place money is taken.
     *
     * PayPal rejects an empty POST here with MALFORMED_REQUEST_JSON, so the
     * body is sent as an explicit empty JSON object.
     *
     * @return array<string, mixed>
     */
    public function captureOrder(string $orderId): array
    {
        $response = Http::withToken($this->accessToken())
            ->acceptJson()
            ->withHeaders(['Prefer' => 'return=representation'])
            ->withBody('{}', 'application/json')
            ->post($this->baseUrl.'/v2/checkout/orders/'.rawurlencode($orderId).'/capture');

        if (! $response->successful()) {
            $error = (array) $response->json();
            $issue = (string) data_get($error, 'details.0.issue', '');

            Log::error('PayPal capture failed', [
                'order' => $orderId,
                'status' => $response->status(),
                'issue' => $issue,
                'body' => substr($response->body(), 0, 800),
            ]);

            if ($issue === 'PAYEE_ACCOUNT_RESTRICTED' || $issue === 'PAYEE_ACCOUNT_LOCKED') {
                throw new PayPalUnavailable(
                    'PayPal is not accepting donations right now. Please use M-Pesa, or try again later.',
                    'PAYEE_ACCOUNT_RESTRICTED at capture'
                );
            }

            throw new \RuntimeException('PayPal did not confirm the payment.');
        }

        return (array) $response->json();
    }

    /**
     * Ask PayPal whether a webhook really came from PayPal.
     *
     * @param  array<string, string>  $headers
     */
    public function verifyWebhookSignature(array $headers, string $body): bool
    {
        $webhookId = (string) config('services.paypal.webhook_id');

        if ($webhookId === '') {
            Log::error('PayPal webhook received but no PAYPAL_WEBHOOK_ID is configured');

            return false;
        }

        $event = json_decode($body, true);

        if (! is_array($event)) {
            return false;
        }

        $response = Http::withToken($this->accessToken())
            ->acceptJson()
            ->post($this->baseUrl.'/v1/notifications/verify-webhook-signature', [
                'auth_algo' => $headers['paypal-auth-algo'] ?? '',
                'cert_url' => $headers['paypal-cert-url'] ?? '',
                'transmission_id' => $headers['paypal-transmission-id'] ?? '',
                'transmission_sig' => $headers['paypal-transmission-sig'] ?? '',
                'transmission_time' => $headers['paypal-transmission-time'] ?? '',
                'webhook_id' => $webhookId,
                'webhook_event' => $event,
            ]);

        if (! $response->successful()) {
            Log::warning('PayPal webhook verification call failed', [
                'status' => $response->status(),
                'body' => substr($response->body(), 0, 400),
            ]);

            return false;
        }

        return $response->json('verification_status') === 'SUCCESS';
    }
}
