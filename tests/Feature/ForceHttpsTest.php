<?php

namespace Tests\Feature;

use Tests\TestCase;

class ForceHttpsTest extends TestCase
{
    public function test_a_plain_http_request_is_redirected_in_production(): void
    {
        config(['app.env' => 'production', 'app.url' => 'https://hocan.org', 'app.debug' => false]);

        $this->get('http://localhost/about')
            ->assertStatus(301)
            ->assertRedirect('https://localhost/about');
    }

    public function test_the_payment_callbacks_are_not_redirected(): void
    {
        config(['app.env' => 'production', 'app.url' => 'https://hocan.org', 'app.debug' => false]);

        // M-Pesa will not follow a redirect, so the callback must answer directly.
        $response = $this->post('http://localhost/mpesa/callback', []);

        $this->assertNotSame(301, $response->getStatusCode());
    }

    public function test_local_requests_are_left_alone(): void
    {
        config(['app.env' => 'local']);

        $this->get('http://localhost/about')->assertOk();
    }
}
