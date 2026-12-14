<?php

namespace Tests\Feature;

use App\Models\ContentBlock;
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
            'services.mpesa.consumer_key' => null,
            'services.mpesa.shortcode' => null,
        ]);
    }

    public function test_the_mpesa_tab_shows_the_paybill_while_daraja_is_not_configured(): void
    {
        $response = $this->get('/donations/donation-form')->assertOk();

        $response->assertSee('Give straight to HOCAN');
        $response->assertSee('4009793');
        $response->assertSee('>HOCAN<', false);
        $response->assertDontSee('Donate via M-Pesa');
    }

    public function test_the_stk_form_returns_once_daraja_credentials_exist(): void
    {
        config([
            'services.mpesa.consumer_key' => 'test-key',
            'services.mpesa.shortcode' => '174379',
        ]);

        $response = $this->get('/donations/donation-form')->assertOk();

        $response->assertSee('Donate via M-Pesa');
        $response->assertDontSee('Give straight to HOCAN');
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
