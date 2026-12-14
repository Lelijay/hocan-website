<?php

namespace App\Mail;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * The receipt a donor gets the moment their gift is confirmed.
 *
 * Sent synchronously from the completion listener: this host has no queue
 * worker, so a queued thank-you would sit in the jobs table forever.
 */
class DonationThankYou extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Donation $donation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Thank you for your gift to HOCAN',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'pages.emails.donation-thank-you',
            with: [
                'donation' => $this->donation,
                'amount' => number_format((float) $this->donation->amount, 2),
                'contactEmail' => (string) config('hocan.contact.email', 'info@hocan.org'),
            ],
        );
    }
}
