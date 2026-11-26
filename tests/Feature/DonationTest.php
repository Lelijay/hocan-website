<?php

namespace Tests\Feature;

use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_pledge_is_recorded_as_pending(): void
    {
        $this->post('/donations/donation-form', [
            'name' => 'Peter Otieno',
            'email' => 'peter@example.com',
            'phone' => '0712345678',
            'amount' => 2500,
            'purpose' => 'Education support',
            'note' => 'Monthly pledge',
        ])->assertRedirect();

        $donation = Donation::firstOrFail();

        $this->assertSame(Donation::STATUS_PENDING, $donation->status);
        $this->assertSame(Donation::METHOD_MPESA, $donation->payment_method);
        $this->assertStringStartsWith('HOCAN-', $donation->reference);
        $this->assertNull($donation->paid_at);
    }

    public function test_pledge_without_phone_uses_paystack(): void
    {
        $this->post('/donations/donation-form', [
            'name' => 'Peter Otieno',
            'email' => 'peter@example.com',
            'amount' => 1000,
            'purpose' => 'General fund',
        ])->assertRedirect();

        $this->assertSame(Donation::METHOD_PAYSTACK, Donation::firstOrFail()->payment_method);
    }

    public function test_amount_below_the_minimum_is_rejected(): void
    {
        $this->post('/donations/donation-form', [
            'name' => 'Peter Otieno',
            'email' => 'peter@example.com',
            'amount' => 1,
            'purpose' => 'General fund',
        ])->assertSessionHasErrors('amount');

        $this->assertSame(0, Donation::count());
    }

    public function test_a_pending_donation_is_not_treated_as_paid(): void
    {
        $donation = Donation::create([
            'name' => 'Mary',
            'email' => 'mary@example.com',
            'amount' => 500,
            'purpose' => 'General fund',
            'payment_method' => Donation::METHOD_MPESA,
            'status' => Donation::STATUS_PENDING,
        ]);

        $this->assertFalse($donation->isCompleted());
        $this->assertSame($donation->status, 'pending');
    }
}
