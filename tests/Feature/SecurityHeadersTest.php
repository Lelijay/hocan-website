<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_send_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString(
            "default-src 'self'",
            (string) $response->headers->get('Content-Security-Policy')
        );
    }

    public function test_hsts_is_only_sent_over_https(): void
    {
        $plain = $this->get('http://localhost/');
        $this->assertNull($plain->headers->get('Strict-Transport-Security'));

        $secure = $this->get('https://localhost/');
        $this->assertNotNull($secure->headers->get('Strict-Transport-Security'));
    }
}
