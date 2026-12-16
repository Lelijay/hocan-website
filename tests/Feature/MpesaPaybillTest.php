<?php

namespace Tests\Feature;

use App\Models\ContentBlock;
use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MpesaPaybillTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // No Daraja credentials in the test environment: the paybill view shows.
        config([
            'services.mpesa.env' => 'sandbox',
            'services.mpesa.stk_enabled' => null,
            'services.mpesa.consumer_key' => null,
            'services.mpesa.consumer_secret' => null,
            'services.mpesa.shortcode' => null,
            'services.mpesa.passkey' => null,
        ]);
    }

    private function configureDaraja(string $env = 'production'): void
    {
        config([
            'services.mpesa.env' => $env,
            'services.mpesa.consumer_key' => 'test-key',
            'services.mpesa.consumer_secret' => 'test-secret',
            'services.mpesa.shortcode' => '4009793',
            'services.mpesa.passkey' => 'test-passkey',
            'services.mpesa.callback_url' => 'https://hocan.org/mpesa/callback?token=secret',
        ]);
    }

    public function test_the_mpesa_tab_shows_the_paybill_while_daraja_is_not_configured(): void
    {
        $response = $this->get('/donations/donation-form')->assertOk();

        $response->assertSee('Give straight to HOCAN');
        $response->assertSee('4009793');
        $response->assertSee('>HOCAN<', false);
        $response->assertDontSee('Donate via M-Pesa');

        $this->postJson('/mpesa/stkpush', [
            'phone' => '0712345678',
            'amount' => 100,
        ])->assertStatus(503);
        $this->assertSame(0, Donation::count());
    }

    public function test_sandbox_credentials_do_not_put_the_stk_form_in_front_of_donors(): void
    {
        $this->configureDaraja('sandbox');

        $response = $this->get('/donations/donation-form')->assertOk();

        $response->assertDontSee('Donate via M-Pesa');
        $response->assertSee('4009793');

        $this->postJson('/mpesa/stkpush', [
            'phone' => '0712345678',
            'amount' => 100,
        ])->assertStatus(503);
    }

    public function test_production_credentials_show_the_stk_form_above_the_paybill_details(): void
    {
        $this->configureDaraja('production');

        $response = $this->get('/donations/donation-form')->assertOk();

        $response->assertSee('Donate via M-Pesa');
        // The paybill details stay on the page underneath the form.
        $response->assertSee('4009793');
        $response->assertSee('>HOCAN<', false);
        $response->assertSee('Or pay directly');
        $response->assertDontSee('Testing in progress');

        // The form comes before the paybill card in the markup.
        $html = $response->getContent();
        $this->assertLessThan(
            mb_strpos($html, 'paybill-card'),
            mb_strpos($html, 'id="donation-form"'),
            'The STK form should sit above the Paybill details.'
        );
    }

    public function test_the_switch_can_preview_the_stk_form_before_production_is_ready(): void
    {
        $this->configureDaraja('sandbox');
        config(['services.mpesa.stk_enabled' => 'true']);

        $this->get('/donations/donation-form')
            ->assertOk()
            ->assertSee('Donate via M-Pesa')
            ->assertSee('4009793')
            ->assertSee('Testing in progress');
    }

    public function test_the_paybill_and_account_can_be_changed_from_page_text(): void
    {
        ContentBlock::create([
            'key' => 'donate.mpesa.paybill',
            'value' => '1234567',
            'label' => 'Donate: M-Pesa Paybill number',
            'group' => 'Donation page',
            'type' => 'text',
            'sort_order' => 0,
        ]);
        ContentBlock::create([
            'key' => 'donate.mpesa.account',
            'value' => 'GENERAL FUND',
            'label' => 'Donate: M-Pesa Paybill account number',
            'group' => 'Donation page',
            'type' => 'text',
            'sort_order' => 1,
        ]);

        $this->get('/donations/donation-form')
            ->assertOk()
            ->assertSee('1234567')
            ->assertSee('GENERAL FUND');
    }
}
