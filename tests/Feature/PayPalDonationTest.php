<?php

namespace Tests\Feature;

use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PayPalDonationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        config([
            'services.paypal.mode' => 'sandbox',
            'services.paypal.client_id' => 'test-client-id',
            'services.paypal.client_secret' => 'test-client-secret',
            'services.paypal.webhook_id' => 'WEBHOOK-1',
            'services.paypal.currency' => 'USD',
        ]);
    }

    private function fakePayPal(array $overrides = []): void
    {
        Http::fake(array_merge([
            'api-m.sandbox.paypal.com/v1/oauth2/token' => Http::response([
                'access_token' => 'A21AA-test-token',
                'expires_in' => 32400,
            ]),
            'api-m.sandbox.paypal.com/v2/checkout/orders' => Http::response([
                'id' => 'ORDER-1',
                'status' => 'CREATED',
            ]),
            'api-m.sandbox.paypal.com/v2/checkout/orders/ORDER-1/capture' => Http::response([
                'id' => 'ORDER-1',
                'status' => 'COMPLETED',
                'payer' => [
                    'email_address' => 'donor@example.com',
                    'name' => ['given_name' => 'Grace'],
                ],
                'purchase_units' => [[
                    'reference_id' => 'HOCAN-REF',
                    'payments' => ['captures' => [[
                        'id' => 'CAPTURE-1',
                        'status' => 'COMPLETED',
                        'amount' => ['currency_code' => 'USD', 'value' => '25.00'],
                    ]]],
                ]],
            ]),
            'api-m.sandbox.paypal.com/v1/notifications/verify-webhook-signature' => Http::response([
                'verification_status' => 'SUCCESS',
            ]),
        ], $overrides));
    }

    public function test_the_paypal_tab_is_hidden_when_credentials_are_missing(): void
    {
        config(['services.paypal.client_id' => null, 'services.paypal.client_secret' => null]);

        $this->get('/donations/donation-form')
            ->assertOk()
            ->assertDontSee('id="paypal-panel"', false);
    }

    public function test_the_paypal_tab_is_shown_when_configured(): void
    {
        $this->get('/donations/donation-form')
            ->assertOk()
            ->assertSee('id="paypal-panel"', false)
            ->assertSee('test-client-id');
    }

    public function test_initializing_records_a_pending_donation_and_an_order(): void
    {
        $this->fakePayPal();

        $response = $this->postJson('/paypal/initialize', [
            'amount' => 25,
            'purpose' => 'Education support',
            'email' => 'donor@example.com',
            'frequency' => 'one_time',
        ]);

        $response->assertOk()
            ->assertJsonPath('id', 'ORDER-1')
            ->assertJsonPath('currency', 'USD');

        $donation = Donation::firstOrFail();

        $this->assertSame(Donation::METHOD_PAYPAL, $donation->payment_method);
        $this->assertSame(Donation::STATUS_PENDING, $donation->status);
        $this->assertSame('USD', $donation->currency);
        $this->assertSame('ORDER-1', $donation->provider_reference);
        $this->assertSame($response->json('reference'), $donation->gateway_reference);

        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/v2/checkout/orders')
            && $request['purchase_units'][0]['amount'] === ['currency_code' => 'USD', 'value' => '25.00']
            && $request['intent'] === 'CAPTURE');
    }

    public function test_a_restricted_merchant_account_is_reported_to_the_donor(): void
    {
        $this->fakePayPal([
            'api-m.sandbox.paypal.com/v2/checkout/orders' => Http::response([
                'name' => 'UNPROCESSABLE_ENTITY',
                'debug_id' => 'debug-123',
                'message' => 'The requested action could not be performed.',
                'details' => [[
                    'issue' => 'PAYEE_ACCOUNT_RESTRICTED',
                    'description' => 'The merchant account is restricted.',
                ]],
            ], 422),
        ]);

        $response = $this->postJson('/paypal/initialize', ['amount' => 10]);

        $response->assertStatus(503);
        $this->assertStringContainsString('not accepting donations', (string) $response->json('message'));

        $donation = Donation::firstOrFail();
        $this->assertSame(Donation::STATUS_FAILED, $donation->status);
        $this->assertNull($donation->provider_reference);
    }

    public function test_the_switch_can_hide_paypal_even_with_credentials_present(): void
    {
        config(['services.paypal.enabled' => false]);

        $this->get('/donations/donation-form')
            ->assertOk()
            ->assertDontSee('id="paypal-panel"', false);

        $this->postJson('/paypal/initialize', ['amount' => 10])->assertStatus(503);

        $this->assertSame(0, Donation::count());
    }

    public function test_monthly_giving_is_refused_for_paypal(): void
    {
        $this->fakePayPal();

        $this->postJson('/paypal/initialize', [
            'amount' => 25,
            'frequency' => 'monthly',
        ])->assertStatus(422);

        $this->assertSame(0, Donation::count());
        Http::assertNothingSent();
    }

    public function test_initializing_without_configuration_is_refused(): void
    {
        config(['services.paypal.client_id' => null, 'services.paypal.client_secret' => null]);

        $this->postJson('/paypal/initialize', ['amount' => 25])
            ->assertStatus(503);

        $this->assertSame(0, Donation::count());
    }

    public function test_capture_completes_the_donation_and_keeps_the_payer_details(): void
    {
        $this->fakePayPal();

        $donation = Donation::create([
            'amount' => 25,
            'currency' => 'USD',
            'payment_method' => Donation::METHOD_PAYPAL,
            'status' => Donation::STATUS_PENDING,
            'gateway_reference' => Donation::newReference(),
            'provider_reference' => 'ORDER-1',
            'purpose' => 'Education support',
        ]);

        $this->postJson('/paypal/capture', [
            'order_id' => 'ORDER-1',
            'reference' => $donation->gateway_reference,
        ])->assertOk()
            ->assertJsonPath('status', 'completed')
            ->assertJsonPath('receipt', 'CAPTURE-1');

        $donation->refresh();

        $this->assertSame(Donation::STATUS_COMPLETED, $donation->status);
        $this->assertSame('CAPTURE-1', $donation->provider_reference);
        $this->assertNotNull($donation->paid_at);
        $this->assertSame('donor@example.com', $donation->email);
        $this->assertSame('Grace', $donation->name);

        // PayPal answers MALFORMED_REQUEST_JSON when the capture body is empty.
        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/capture')
            && $request->body() === '{}');
    }

    public function test_a_second_capture_of_a_paid_donation_does_not_charge_again(): void
    {
        $this->fakePayPal();

        $donation = Donation::create([
            'amount' => 25,
            'currency' => 'USD',
            'payment_method' => Donation::METHOD_PAYPAL,
            'status' => Donation::STATUS_COMPLETED,
            'gateway_reference' => Donation::newReference(),
            'provider_reference' => 'ORDER-1',
            'paid_at' => now(),
        ]);

        $this->postJson('/paypal/capture', [
            'order_id' => 'ORDER-1',
            'reference' => $donation->gateway_reference,
        ])->assertOk()->assertJsonPath('status', 'completed');

        Http::assertNotSent(fn ($request) => str_contains($request->url(), '/capture'));
    }

    public function test_capture_is_refused_when_paypal_reports_less_than_pledged(): void
    {
        $this->fakePayPal([
            'api-m.sandbox.paypal.com/v2/checkout/orders/ORDER-1/capture' => Http::response([
                'status' => 'COMPLETED',
                'purchase_units' => [[
                    'payments' => ['captures' => [[
                        'id' => 'CAPTURE-1',
                        'status' => 'COMPLETED',
                        'amount' => ['currency_code' => 'USD', 'value' => '1.00'],
                    ]]],
                ]],
            ]),
        ]);

        $donation = Donation::create([
            'amount' => 25,
            'currency' => 'USD',
            'payment_method' => Donation::METHOD_PAYPAL,
            'status' => Donation::STATUS_PENDING,
            'gateway_reference' => Donation::newReference(),
            'provider_reference' => 'ORDER-1',
        ]);

        $this->postJson('/paypal/capture', [
            'order_id' => 'ORDER-1',
            'reference' => $donation->gateway_reference,
        ])->assertStatus(422);

        $this->assertSame(Donation::STATUS_FAILED, $donation->refresh()->status);
    }

    public function test_webhook_rejects_an_unverified_caller(): void
    {
        $this->fakePayPal([
            'api-m.sandbox.paypal.com/v1/notifications/verify-webhook-signature' => Http::response([
                'verification_status' => 'FAILURE',
            ]),
        ]);

        $this->postJson('/paypal/webhook', ['event_type' => 'PAYMENT.CAPTURE.COMPLETED'])
            ->assertStatus(401);
    }

    public function test_webhook_completes_a_donation_by_order_id(): void
    {
        $this->fakePayPal();

        $donation = Donation::create([
            'amount' => 25,
            'currency' => 'USD',
            'payment_method' => Donation::METHOD_PAYPAL,
            'status' => Donation::STATUS_PENDING,
            'gateway_reference' => Donation::newReference(),
            'provider_reference' => 'ORDER-1',
        ]);

        $this->postJson('/paypal/webhook', [
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'CAPTURE-9',
                'custom_id' => $donation->gateway_reference,
                'amount' => ['currency_code' => 'USD', 'value' => '25.00'],
                'supplementary_data' => ['related_ids' => ['order_id' => 'ORDER-1']],
            ],
        ])->assertOk();

        $donation->refresh();

        $this->assertSame(Donation::STATUS_COMPLETED, $donation->status);
        $this->assertSame('CAPTURE-9', $donation->provider_reference);
    }

    public function test_webhook_ignores_an_amount_mismatch(): void
    {
        $this->fakePayPal();

        $donation = Donation::create([
            'amount' => 25,
            'currency' => 'USD',
            'payment_method' => Donation::METHOD_PAYPAL,
            'status' => Donation::STATUS_PENDING,
            'gateway_reference' => Donation::newReference(),
            'provider_reference' => 'ORDER-1',
        ]);

        $this->postJson('/paypal/webhook', [
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'CAPTURE-9',
                'custom_id' => $donation->gateway_reference,
                'amount' => ['currency_code' => 'USD', 'value' => '1.00'],
            ],
        ])->assertOk();

        $this->assertSame(Donation::STATUS_PENDING, $donation->refresh()->status);
    }
}
