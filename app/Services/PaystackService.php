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
        $this->secretKey = config('services.paystack.secret_key');
    }

    public function initializeTransaction(string $email, int $amountKobo, string $reference, array $metadata = []): array
    {
        $response = Http::withToken($this->secretKey)
            ->post("{$this->baseUrl}/transaction/initialize", [
                'email' => $email,
                'amount' => $amountKobo, // Paystack uses the smallest currency unit
                'reference' => $reference,
                'callback_url' => config('services.paystack.callback_url'),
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