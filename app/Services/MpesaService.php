<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MpesaService
{
    protected string $baseUrl;
    protected string $shortcode;
    protected string $passkey;
    protected string $callbackUrl;

    public function __construct()
    {
        // These come from env and may be null before setup: cast so an
        // unconfigured install can still render the donate page.
        $this->baseUrl = (string) config('services.mpesa.base_url');
        $this->shortcode = (string) config('services.mpesa.shortcode');
        $this->passkey = (string) config('services.mpesa.passkey');
        $this->callbackUrl = (string) config('services.mpesa.callback_url');
    }

    /**
     * All four Daraja values are needed before an STK push can be attempted.
     */
    public function isConfigured(): bool
    {
        return filled(config('services.mpesa.consumer_key'))
            && filled(config('services.mpesa.consumer_secret'))
            && filled(config('services.mpesa.shortcode'))
            && filled(config('services.mpesa.passkey'));
    }

    /**
     * Sandbox shortcode 174379 moves no real money and only prompts whitelisted
     * test numbers, so the STK form is offered to donors only in production
     * unless MPESA_STK_ENABLED says otherwise.
     */
    public function isStkEnabled(): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        $flag = config('services.mpesa.stk_enabled');

        if ($flag !== null && $flag !== '') {
            return filter_var($flag, FILTER_VALIDATE_BOOL);
        }

        return config('services.mpesa.env') === 'production';
    }

    // Cache the OAuth token — it's valid ~1 hour, no need to fetch it every request
    public function getAccessToken(): string
    {
        return Cache::remember('mpesa_access_token', 3500, function () {
            $response = Http::withBasicAuth(
                config('services.mpesa.consumer_key'),
                config('services.mpesa.consumer_secret')
            )->get("{$this->baseUrl}/oauth/v1/generate", [
                'grant_type' => 'client_credentials',
            ]);

            if (! $response->successful()) {
                Log::error('Mpesa token fetch failed', ['body' => $response->body()]);
                throw new \RuntimeException('Unable to authenticate with M-Pesa.');
            }

            return $response->json('access_token');
        });
    }

    public function stkPush(string $phone, int $amount, string $accountRef, string $description): array
    {
        $timestamp = now()->format('YmdHis');
        $password = base64_encode($this->shortcode . $this->passkey . $timestamp);

        $response = Http::withToken($this->getAccessToken())
            ->post("{$this->baseUrl}/mpesa/stkpush/v1/processrequest", [
                'BusinessShortCode' => $this->shortcode,
                'Password' => $password,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $phone,
                'PartyB' => $this->shortcode,
                'PhoneNumber' => $phone,
                'CallBackURL' => $this->callbackUrl,
                'AccountReference' => $accountRef,
                'TransactionDesc' => $description,
            ]);

        if (! $response->successful()) {
            Log::error('Mpesa STK push failed', ['body' => $response->body()]);
            throw new \RuntimeException('Unable to initiate M-Pesa payment.');
        }

        return $response->json();
    }
    public static function normalizePhone(string $phone): string
{
    $phone = preg_replace('/\D/', '', $phone); // strip non-digits

    if (str_starts_with($phone, '0')) {
        $phone = '254' . substr($phone, 1);
    } elseif (str_starts_with($phone, '7') || str_starts_with($phone, '1')) {
        $phone = '254' . $phone;
    }

    return $phone; // should now be 2547XXXXXXXX or 2541XXXXXXXX
}
}