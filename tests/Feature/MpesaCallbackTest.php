<?php

namespace Tests\Feature;

use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MpesaCallbackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.mpesa.callback_secret' => 'callback-secret']);
    }

    private function donation(string $status, ?string $checkoutId = 'ws_CO_123'): Donation
    {
        return Donation::create([
            'name' => 'M-Pesa Donor',
            'phone' => '254708374149',
            'amount' => 500,
            'currency' => 'KES',
            'frequency' => 'one_time',
            'is_recurring' => false,
            'purpose' => 'Where it is needed most',
            'payment_method' => Donation::METHOD_MPESA,
            'status' => $status,
            'reference' => Donation::newReference(),
            'checkout_request_id' => $checkoutId,
        ]);
    }

    private function payload(string $checkoutId, int $resultCode = 0, string $receipt = 'TEST123456'): array
    {
        return [
            'Body' => ['stkCallback' => [
                'MerchantRequestID' => 'mr-1',
                'CheckoutRequestID' => $checkoutId,
                'ResultCode' => $resultCode,
                'ResultDesc' => $resultCode === 0 ? 'The process has been successfully completed' : 'Request cancelled',
                'CallbackMetadata' => ['Item' => [
                    ['Name' => 'Amount', 'Value' => 500],
                    ['Name' => 'MpesaReceiptNumber', 'Value' => $receipt],
                    ['Name' => 'PhoneNumber', 'Value' => 254708374149],
                ]],
            ]],
        ];
    }

    public function test_a_success_callback_completes_a_processing_donation(): void
    {
        $donation = $this->donation(Donation::STATUS_PROCESSING);

        $this->postJson('/mpesa/callback?token=callback-secret', $this->payload('ws_CO_123'))
            ->assertOk()
            ->assertJsonPath('ResultCode', 0);

        $donation->refresh();
        $this->assertSame(Donation::STATUS_COMPLETED, $donation->status);
        $this->assertSame('TEST123456', $donation->provider_reference);
    }

    public function test_a_cancelled_callback_marks_the_donation_failed(): void
    {
        $donation = $this->donation(Donation::STATUS_PROCESSING);

        $this->postJson('/mpesa/callback?token=callback-secret', $this->payload('ws_CO_123', 1032))
            ->assertOk();

        $this->assertSame(Donation::STATUS_FAILED, $donation->fresh()->status);
    }

    public function test_the_first_final_result_wins_even_if_safaricom_retries(): void
    {
        $donation = $this->donation(Donation::STATUS_PROCESSING);

        // First callback: the donor cancelled.
        $this->postJson('/mpesa/callback?token=callback-secret', $this->payload('ws_CO_123', 1032))->assertOk();
        // A retry/duplicate arrives claiming success.
        $this->postJson('/mpesa/callback?token=callback-secret', $this->payload('ws_CO_123', 0, 'LATE999999'))->assertOk();

        $donation->refresh();
        $this->assertSame(Donation::STATUS_FAILED, $donation->status);
        $this->assertNull($donation->provider_reference);
    }

    public function test_a_callback_without_the_shared_secret_is_rejected(): void
    {
        $donation = $this->donation(Donation::STATUS_PROCESSING);

        $this->postJson('/mpesa/callback', $this->payload('ws_CO_123'))->assertStatus(403);

        $this->assertSame(Donation::STATUS_PROCESSING, $donation->fresh()->status);
    }
}
