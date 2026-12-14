<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaystackService
{
    protected string $secretKey;
    protected string $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $this->secretKey = (string) config('services.paystack.secret_key');
    }

    /**
     * Both the public key (shown to the browser) and the secret key (server
     * side) must be present before the Card tab can be offered.
     */
    public function isConfigured(): bool
    {
        return filled(config('services.paystack.public_key'))
            && filled(config('services.paystack.secret_key'));
    }

    public function isEnabled(): bool
    {
        return $this->isConfigured() && (bool) config('services.paystack.enabled', true);
    }

    public function initializeTransaction(string $email, int $amountKobo, string $reference, array $metadata = []): array
    {
        // Paystack calls this URL after checkout; default it to our callback
        // route so a missing env line does not strand the donor on Paystack's
        // own confirmation page.
        $callbackUrl = config('services.paystack.callback_url') ?: route('paystack.callback');

        $response = Http::withToken($this->secretKey)
            ->post("{$this->baseUrl}/transaction/initialize", [
                'email' => $email,
                'amount' => $amountKobo, // Paystack uses the smallest currency unit
                'reference' => $reference,
                'callback_url' => $callbackUrl,
                'currency' => 'KES',
                'metadata' => $metadata,
            ]);

        if (! $response->successful()) {
            Log::error('Paystack init failed', ['body' => $response->body()]);
            throw new \RuntimeException('Unable to initialize Paystack payment.');
        }

        return $response->json('data');
    }

    public function verifyTransaction(string $reference): array
    {
        $response = Http::withToken($this->secretKey)
            ->get("{$this->baseUrl}/transaction/verify/{$reference}");

        if (! $response->successful()) {
            Log::error('Paystack verify failed', ['body' => $response->body()]);
            throw new \RuntimeException('Unable to verify Paystack payment.');
        }

        return $response->json('data');
    }
}