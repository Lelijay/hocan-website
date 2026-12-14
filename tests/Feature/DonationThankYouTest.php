<?php

namespace Tests\Feature;

use App\Mail\DonationThankYou;
use App\Models\Donation;
use App\Services\SmsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DonationThankYouTest extends TestCase
{
    use RefreshDatabase;

    private function donation(array $attributes = []): Donation
    {
        return Donation::create(array_merge([
            'amount' => 25,
            'currency' => 'USD',
            'payment_method' => 'paypal',
            'status' => Donation::STATUS_PENDING,
            'gateway_reference' => Donation::newReference(),
            'provider_reference' => 'ORDER-1',
            'email' => 'donor@example.com',
            'name' => 'Grace',
            'purpose' => 'Education support',
        ], $attributes));
    }

    public function test_completing_a_donation_emails_the_donor(): void
    {
        Mail::fake();

        $this->donation()->markCompleted('CAPTURE-1', 'PayPal capture');

        Mail::assertSent(DonationThankYou::class, function (DonationThankYou $mail) {
            return $mail->hasTo('donor@example.com')
                && $mail->donation->status === Donation::STATUS_COMPLETED;
        });
    }

    public function test_a_donation_without_an_email_sends_nothing(): void
    {
        Mail::fake();

        $this->donation(['email' => null])->markCompleted('CAPTURE-1');

        Mail::assertNothingSent();
    }

    public function test_completing_twice_sends_only_one_thank_you(): void
    {
        Mail::fake();

        $donation = $this->donation();
        $donation->markCompleted('CAPTURE-1');
        $donation->refresh();
        $donation->markCompleted('CAPTURE-1');

        Mail::assertSent(DonationThankYou::class, 1);
    }

    public function test_a_failing_mail_does_not_break_the_completion(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('smtp down'));

        $donation = $this->donation();
        $donation->markCompleted('CAPTURE-1');

        $this->assertSame(Donation::STATUS_COMPLETED, $donation->refresh()->status);
    }

    public function test_an_sms_goes_out_when_the_gateway_is_configured(): void
    {
        Mail::fake();
        Http::fake([
            'api.africastalking.com/*' => Http::response([
                'SMSMessageData' => ['Recipients' => [['status' => 'Success', 'number' => '+254712345678']]],
            ]),
        ]);

        config([
            'services.sms.enabled' => true,
            'services.sms.username' => 'hocan',
            'services.sms.api_key' => 'test-key',
            'services.sms.sender_id' => 'HOCAN',
        ]);

        $this->donation(['phone' => '0712345678'])->markCompleted('CAPTURE-1');

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'messaging')
                && $request['to'] === '+254712345678'
                && str_contains((string) $request['message'], 'Thank you for your gift')
                && $request['from'] === 'HOCAN';
        });
    }

    public function test_no_sms_is_attempted_while_the_gateway_is_off(): void
    {
        Mail::fake();
        Http::fake();

        config(['services.sms.enabled' => false]);

        $this->donation(['phone' => '0712345678'])->markCompleted('CAPTURE-1');

        Http::assertNothingSent();
    }

    public function test_kenyan_numbers_are_normalised_for_the_gateway(): void
    {
        $sms = new SmsService();

        $this->assertSame('+254712345678', $sms->normalise('0712345678'));
        $this->assertSame('+254712345678', $sms->normalise('+254712345678'));
        $this->assertSame('+254712345678', $sms->normalise('254712345678'));
        $this->assertSame('+254712345678', $sms->normalise('712345678'));
        $this->assertSame('+254712345678', $sms->normalise('0712 345 678'));
    }
}
