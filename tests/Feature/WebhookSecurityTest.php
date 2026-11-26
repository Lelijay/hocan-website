<?php

namespace Tests\Feature;

use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebhookSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function pendingDonation(string $method, string $reference = 'HOCAN-TEST-1'): Donation
    {
        return Donation::create([
            'name' => 'Donor',
            'email' => 'donor@example.com',
            'amount' => 1000,
            'purpose' => 'General fund',
            'payment_method' => $method,
            'status' => Donation::STATUS_PENDING,
            'gateway_reference' => $method === Donation::METHOD_PAYSTACK ? $reference : null,
            'checkout_request_id' => $method === Donation::METHOD_MPESA ? 'ws_CO_123' : null,
        ]);
    }

    public function test_paystack_webhook_rejects_a_bad_signature(): void
    {
        config(['services.paystack.secret_key' => 'sk_test_secret']);

        $donation = $this->pendingDonation(Donation::METHOD_PAYSTACK);

        $this->postJson('/paystack/webhook', [
            'event' => 'charge.success',
            'data' => ['reference' => $donation->gateway_reference, 'amount' => 100000],
        ], ['x-paystack-signature' => 'not-the-right-signature'])
            ->assertStatus(401);

        $this->assertSame(Donation::STATUS_PENDING, $donation->fresh()->status);
    }

    public function test_paystack_webhook_completes_a_verified_payment(): void
    {
        config(['services.paystack.secret_key' => 'sk_test_secret']);

        $donation = $this->pendingDonation(Donation::METHOD_PAYSTACK);

        $payload = json_encode([
            'event' => 'charge.success',
            'data' => [
                'reference' => $donation->gateway_reference,
                'amount' => 100000,
                'gateway_response' => 'Successful',
            ],
        ]);

        $signature = hash_hmac('sha512', $payload, 'sk_test_secret');

        $this->call('POST', '/paystack/webhook', [], [], [], [
            'HTTP_X_PAYSTACK_SIGNATURE' => $signature,
            'CONTENT_TYPE' => 'application/json',
        ], $payload)->assertOk();

        $fresh = $donation->fresh();
        $this->assertSame(Donation::STATUS_COMPLETED, $fresh->status);
        $this->assertNotNull($fresh->paid_at);
    }

    public function test_mpesa_callback_is_refused_when_no_verification_is_configured(): void
    {
        config(['services.mpesa.callback_secret' => null, 'services.mpesa.callback_ips' => []]);

        $donation = $this->pendingDonation(Donation::METHOD_MPESA);

        $this->postJson('/mpesa/callback', [
            'Body' => ['stkCallback' => [
                'CheckoutRequestID' => 'ws_CO_123',
                'ResultCode' => 0,
                'ResultDesc' => 'The service request is processed successfully.',
                'CallbackMetadata' => ['Item' => [
                    ['Name' => 'MpesaReceiptNumber', 'Value' => 'QK12345678'],
                ]],
            ]],
        ])->assertStatus(403);

        $this->assertSame(Donation::STATUS_PENDING, $donation->fresh()->status);
    }

    public function test_mpesa_callback_with_the_shared_secret_completes_the_payment(): void
    {
        config(['services.mpesa.callback_secret' => 'test-token']);

        $donation = $this->pendingDonation(Donation::METHOD_MPESA);

        $this->postJson('/mpesa/callback?token=test-token', [
            'Body' => ['stkCallback' => [
                'CheckoutRequestID' => 'ws_CO_123',
                'ResultCode' => 0,
                'ResultDesc' => 'The service request is processed successfully.',
                'CallbackMetadata' => ['Item' => [
                    ['Name' => 'MpesaReceiptNumber', 'Value' => 'QK12345678'],
                ]],
            ]],
        ])->assertOk();

        $fresh = $donation->fresh();
        $this->assertSame(Donation::STATUS_COMPLETED, $fresh->status);
        $this->assertSame('QK12345678', $fresh->provider_reference);
    }

    public function test_mpesa_callback_with_a_wrong_secret_is_refused(): void
    {
        config(['services.mpesa.callback_secret' => 'test-token']);

        $donation = $this->pendingDonation(Donation::METHOD_MPESA);

        $this->postJson('/mpesa/callback?token=wrong', [
            'Body' => ['stkCallback' => ['CheckoutRequestID' => 'ws_CO_123', 'ResultCode' => 0]],
        ])->assertStatus(403);

        $this->assertSame(Donation::STATUS_PENDING, $donation->fresh()->status);
    }
}
