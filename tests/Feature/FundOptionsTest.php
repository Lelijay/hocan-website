<?php

namespace Tests\Feature;

use App\Models\ContentBlock;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FundOptionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // The fund dropdown sits in the PayPal panel, which only renders when
        // PayPal is configured.
        config([
            'services.paypal.client_id' => 'test-client-id',
            'services.paypal.client_secret' => 'test-client-secret',
        ]);
    }

    public function test_the_dropdown_falls_back_to_the_built_in_funds(): void
    {
        $this->get('/donations/donation-form')
            ->assertOk()
            ->assertSee('Where it is needed most')
            ->assertSee('Education support');
    }

    public function test_an_administrator_can_change_the_fund_list(): void
    {
        ContentBlock::create([
            'key' => 'donate.funds.options',
            'value' => "General fund\nSchool fees\nWater project",
            'label' => 'Donate: fund list (one per line)',
            'group' => 'Donation page',
            'type' => 'textarea',
            'sort_order' => 0,
        ]);

        $response = $this->get('/donations/donation-form')->assertOk();

        $response->assertSee('value="General fund"', false);
        $response->assertSee('value="Water project"', false);
        $response->assertDontSee('value="SGBV Rescue Centre"', false);
    }

    public function test_blank_lines_in_the_block_are_ignored(): void
    {
        ContentBlock::create([
            'key' => 'donate.funds.options',
            'value' => "\n  General fund  \n\n\nSchool fees\n\n",
            'label' => 'Donate: fund list (one per line)',
            'group' => 'Donation page',
            'type' => 'textarea',
            'sort_order' => 0,
        ]);

        $this->assertSame(
            ['General fund', 'School fees'],
            content_list('donate.funds.options')
        );
    }
}
