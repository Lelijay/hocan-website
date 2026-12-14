<?php

namespace App\Listeners;

use App\Events\DonationCompleted;
use App\Mail\DonationThankYou;
use App\Services\SmsService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Thanks the donor by email, and by SMS when we hold a phone number and the
 * gateway is configured.
 *
 * Both sends are synchronous and individually wrapped: this host runs no queue
 * worker, and a failed thank-you must never surface as a failed payment.
 */
class SendDonationThankYou
{
    public function handle(DonationCompleted $event): void
    {
        $donation = $event->donation;

        if (filled($donation->email)) {
            try {
                Mail::to($donation->email)->send(new DonationThankYou($donation));
            } catch (\Throwable $e) {
                Log::error('Donation thank-you email failed', [
                    'reference' => $donation->gateway_reference,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if (filled($donation->phone)) {
            $sms = new SmsService();

            if (! $sms->isConfigured()) {
                return;
            }

            $message = sprintf(
                'Thank you for your gift of %s %s to HOCAN. Reference %s.',
                $donation->currency,
                number_format((float) $donation->amount, 2),
                $donation->gateway_reference
            );

            try {
                $sms->send((string) $donation->phone, $message);
            } catch (\Throwable $e) {
                Log::error('Donation thank-you SMS failed', [
                    'reference' => $donation->gateway_reference,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
