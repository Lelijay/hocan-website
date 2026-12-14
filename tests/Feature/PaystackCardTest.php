<?php

namespace Tests\Feature;

use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaystackCardTest extends TestCase
{
    use RefreshDatabase;

    private function configurePaystack(): void
    {
        config([
            'services.paystack.enabled' => true,
            'services.paystack.public_key' => 'pk_test_hocan',
            'services.paystack.secret_key' => 'sk_test_hocan',
            'services.paystack.callback_url' => null,
        ]);
    }

    public function test_the_card_tab_is_hidden_until_paystack_keys_are_set(): void
    {
        config([
            'services.paystack.public_key' => null,
            'services.paystack.secret_key' => null,
        ]);

        $this->get('/donations/donation-form')
            ->assertOk()
            ->assertDontSee('id="paystack-panel"', false)
            ->assertSee('4009793');

        $this->postJson('/paystack/initialize', [
            'email' => 'donor@example.com',
            'amount' => 1000,
        ])->assertStatus(503);

        $this->assertSame(0, Donation::count());
    }

    public function test_the_card_tab_is_default_and_shows_the_paystack_panel(): void
    {
        $this->configurePaystack();

        $response = $this->get('/donations/donation-form')->assertOk();

        $response->assertSee('data-method="card"', false);
        $response->assertSee('id="paystack-panel"', false);
        $response->assertSee('Give by card');
        // Funds dropdown is shared with the other panels.
        $response->assertSee('Emergency shelter');
        // The M-Pesa paybill is one click away, not the default.
        $response->assertSee('data-method="mpesa"', false);
        // No sign of the dead PayPal integration.
        $response->assertDontSee('id="paypal-panel"', false);
    }

    public function test_the_switch_can_pause_card_payments_without_removing_keys(): void
    {
        $this->configurePaystack();
        config(['services.paystack.enabled' => false]);

        $this->get('/donations/donation-form')
            ->assertOk()
            ->assertDontSee('id="paystack-panel"', false)
            ->assertSee('4009793');

        $this->postJson('/paystack/initialize', [
            'email' => 'donor@example.com',
            'amount' => 1000,
        ])->assertStatus(503);
    }

    public function test_initialize_creates_a_pending_donation_and_returns_the_checkout_url(): void
    {
        $this->configurePaystack();

        Http::fake([
            'api.paystack.co/transaction/initialize' => Http::response([
                'status' => true,
                'data' => [
                    'authorization_url' => 'https://checkout.paystack.com/abc123',
                    'reference' => 'HOCAN-REF',
                ],
            ], 200),
        ]);

        $response = $this->postJson('/paystack/initialize', [
            'name' => 'Jane Donor',
            'email' => 'donor@example.com',
            'amount' => 2500,
            'purpose' => 'Education support',
            'frequency' => 'one_time',
        ]);

        $response->assertOk()->assertJsonPath('authorization_url', 'https://checkout.paystack.com/abc123');

        $donation = Donation::firstOrFail();
        $this->assertSame(Donation::METHOD_PAYSTACK, $donation->payment_method);
        $this->assertSame(Donation::STATUS_PENDING, $donation->status);
        $this->assertSame('2500.00', (string) $donation->amount);
        $this->assertSame('KES', $donation->currency);

        Http::assertSent(function ($request) use ($donation) {
            return $request->url() === 'https://api.paystack.co/transaction/initialize'
                && $request['amount'] === 250000        // kobo: smallest unit
                && $request['currency'] === 'KES'
                && $request['reference'] === $donation->gateway_reference
                && $request['callback_url'] === route('paystack.callback');
        });
    }

    public function test_the_callback_verifies_and_marks_the_donation_completed(): void
    {
        $this->configurePaystack();

        $donation = Donation::create([
            'name' => 'Jane Donor',
            'email' => 'donor@example.com',
            'amount' => 2500,
            'currency' => 'KES',
            'frequency' => 'one_time',
            'is_recurring' => false,
            'purpose' => 'Education support',
            'payment_method' => Donation::METHOD_PAYSTACK,
            'status' => Donation::STATUS_PENDING,
            'gateway_reference' => 'HOCAN-CB-1',
        ]);

        Http::fake([
            'api.paystack.co/transaction/verify/HOCAN-CB-1' => Http::response([
                'status' => true,
                'data' => [
                    'status' => 'success',
                    'reference' => 'HOCAN-CB-1',
                    'amount' => 250000,
                    'gateway_response' => 'Successful',
                ],
            ], 200),
        ]);

        $response = $this->get('/paystack/callback?reference=HOCAN-CB-1');

        $response->assertRedirect(route('donations.donation-form'));
        $response->assertSessionHas('paystack_result', fn (array $result) => $result['status'] === Donation::STATUS_COMPLETED
            && $result['amount'] == 2500
            && $result['currency'] === 'KES');

        $this->assertSame(Donation::STATUS_COMPLETED, $donation->fresh()->status);
    }

    public function test_the_callback_marks_a_short_payment_failed(): void
    {
        $this->configurePaystack();

        $donation = Donation::create([
            'name' => 'Jane Donor',
            'email' => 'donor@example.com',
            'amount' => 2500,
            'currency' => 'KES',
            'frequency' => 'one_time',
            'is_recurring' => false,
            'purpose' => 'Education support',
            'payment_method' => Donation::METHOD_PAYSTACK,
            'status' => Donation::STATUS_PENDING,
            'gateway_reference' => 'HOCAN-CB-2',
        ]);

        Http::fake([
            'api.paystack.co/transaction/verify/HOCAN-CB-2' => Http::response([
                'status' => true,
                'data' => [
                    'status' => 'success',
                    'reference' => 'HOCAN-CB-2',
                    'amount' => 100000, // donor paid less than the pledge
                    'gateway_response' => 'Successful',
                ],
            ], 200),
        ]);

        $this->get('/paystack/callback?reference=HOCAN-CB-2')->assertRedirect(route('donations.donation-form'));

        $this->assertSame(Donation::STATUS_FAILED, $donation->fresh()->status);
    }
}
