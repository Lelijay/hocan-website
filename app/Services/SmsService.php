<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * SMS through Africa's Talking.
 *
 * The project already targets Africa's Talking for school messaging, so the
 * same account can carry donation acknowledgements. Nothing is sent until the
 * credentials are set: SMS_ENABLED, SMS_USERNAME, SMS_API_KEY, and optionally
 * SMS_SENDER_ID (an approved alphanumeric sender or short code).
 */
class SmsService
{
    public function isConfigured(): bool
    {
        return (bool) config('services.sms.enabled')
            && filled(config('services.sms.username'))
            && filled(config('services.sms.api_key'));
    }

    /**
     * Kenyan numbers reach the gateway as +2547XXXXXXXX, whatever shape the
     * donor typed into the form.
     */
    public function normalise(string $phone): string
    {
        $digits = preg_replace('/[^0-9+]/', '', $phone) ?? '';

        if (str_starts_with($digits, '+254')) {
            return $digits;
        }

        if (str_starts_with($digits, '254')) {
            return '+' . $digits;
        }

        if (str_starts_with($digits, '0')) {
            return '+254' . substr($digits, 1);
        }

        if (preg_match('/^[17]\d{8}$/', $digits) === 1) {
            return '+254' . $digits;
        }

        return $digits;
    }

    public function send(string $to, string $message): void
    {
        if (! $this->isConfigured()) {
            throw new \RuntimeException('SMS is not configured.');
        }

        $payload = [
            'username' => (string) config('services.sms.username'),
            'to' => $this->normalise($to),
            'message' => mb_substr($message, 0, 480),
        ];

        if (filled(config('services.sms.sender_id'))) {
            $payload['from'] = (string) config('services.sms.sender_id');
        }

        $response = Http::withHeaders(['apiKey' => (string) config('services.sms.api_key')])
            ->asForm()
            ->acceptJson()
            ->post((string) config('services.sms.endpoint'), $payload);

        if (! $response->successful()) {
            Log::error('SMS gateway refused the message', [
                'status' => $response->status(),
                'body' => substr($response->body(), 0, 300),
            ]);

            throw new \RuntimeException('The SMS gateway refused the message.');
        }

        $status = (string) $response->json('SMSMessageData.Recipients.0.status', '');

        if ($status !== '' && ! str_contains(strtolower($status), 'success')) {
            Log::warning('SMS not accepted for the recipient', ['status' => $status, 'to' => $payload['to']]);
        }
    }
}
