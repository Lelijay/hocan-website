<?php

namespace App\Events;

use App\Models\Donation;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Fired once, the moment a donation's money is confirmed by the gateway.
 *
 * Nothing in the payment path acts on the thank-you side effects, so a mail or
 * SMS failure can never make a payment look failed.
 */
class DonationCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public Donation $donation) {}
}
