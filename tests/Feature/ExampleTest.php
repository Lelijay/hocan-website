<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_homepage_returns_hocan_prototype(): void
    {
        $response = $this->get('/');

        $response
            ->assertStatus(200)
            ->assertSee('Hosanna Child Advocacy Network')
            ->assertSee('images/hocan-logo.png')
            ->assertSee('Protecting girls. Restoring dignity. Rebuilding futures.')
            ->assertSee('Child Protection Program')
            ->assertSee('HOCAN SGBV Rescue Centre');
    }

    public function test_core_site_pages_are_available(): void
    {
        foreach ([
            '/about' => 'Respect for Diversity',
            '/projects' => 'Explore HOCAN’s core programs',
            '/news' => 'A Journey of Transformation',
            '/contact' => 'info@hocan.org',
            '/donations/donation-form' => 'Make a donation',
        ] as $path => $text) {
            $this->get($path)
                ->assertStatus(200)
                ->assertSee($text);
        }
    }

    public function test_project_pages_are_available(): void
    {
        foreach (config('hocan.projects') as $project) {
            $this->get('/projects/'.$project['slug'])
                ->assertStatus(200)
                ->assertSee($project['title'])
                ->assertSee('Key activities');
        }
    }

    public function test_contact_form_accepts_valid_submission(): void
    {
        $this->post('/contact', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'subject' => 'Partnership',
            'message' => 'We would like to support HOCAN.',
        ])->assertRedirect()
            ->assertSessionHas('status', 'Thank you. Your message has been received by HOCAN.');
    }

    public function test_donation_form_accepts_valid_submission(): void
    {
        $this->post('/donations/donation-form', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'amount' => 'KES 5,000',
            'purpose' => 'Education support',
            'note' => 'For girls returning to school.',
        ])->assertRedirect()
            ->assertSessionHas('status', 'Thank you for supporting HOCAN. We will follow up with donation instructions.');
    }
}
