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
        $this->baseUrl = config('services.mpesa.base_url');
        $this->shortcode = config('services.mpesa.shortcode');
        $this->passkey = config('services.mpesa.passkey');
        $this->callbackUrl = config('services.mpesa.callback_url');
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