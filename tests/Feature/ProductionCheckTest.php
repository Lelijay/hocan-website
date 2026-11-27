<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_fails_when_the_site_is_not_configured_for_production(): void
    {
        $this->artisan('hocan:production-check')
            ->expectsOutputToContain('APP_ENV is "testing"')
            ->assertFailed();
    }

    public function test_it_passes_the_environment_checks_when_production_is_configured(): void
    {
        config([
            'app.env' => 'production',
            'app.debug' => false,
            'app.url' => 'https://hocan.org',
            'session.secure' => true,
            'session.encrypt' => true,
        ]);

        $this->artisan('hocan:production-check')
            ->expectsOutputToContain('PASS Application environment is production')
            ->expectsOutputToContain('PASS Debug mode is off')
            ->expectsOutputToContain('PASS Site address uses HTTPS')
            ->expectsOutputToContain('PASS Session cookies are secure and encrypted')
            ->run();
    }

    public function test_it_warns_about_a_configured_mpesa_gateway_without_a_callback_secret(): void
    {
        config([
            'services.mpesa.consumer_key' => 'a-key',
            'services.mpesa.callback_secret' => null,
        ]);

        $this->artisan('hocan:production-check')
            ->expectsOutputToContain('M-Pesa is configured without MPESA_CALLBACK_SECRET')
            ->run();
    }
}
