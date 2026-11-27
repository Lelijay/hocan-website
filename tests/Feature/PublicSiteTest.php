<?php

namespace Tests\Feature;

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_static_pages_load(): void
    {
        $this->get('/about')->assertOk();
        $this->get('/projects')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/donations/donation-form')->assertOk();
    }

    public function test_a_project_page_loads(): void
    {
        \App\Models\Project::create([
            'title' => 'Child Protection Program',
            'slug' => 'child-protection-program',
            'summary' => 'Advocacy and safeguarding.',
            'body' => '<p>Body</p>',
            'is_published' => true,
        ]);

        $this->get('/projects/child-protection-program')->assertOk();
    }

    public function test_unknown_project_returns_404(): void
    {
        $this->get('/projects/not-a-real-project')->assertNotFound();
    }

    public function test_news_index_lists_published_articles(): void
    {
        News::create([
            'title' => 'A test story',
            'slug' => 'a-test-story',
            'content' => 'Body text',
            'published_at' => now()->subDay(),
        ]);

        $this->get('/news')
            ->assertOk()
            ->assertSee('A test story');
    }

    public function test_future_news_is_not_published(): void
    {
        News::create([
            'title' => 'Not yet public',
            'slug' => 'not-yet-public',
            'content' => 'Body text',
            'published_at' => now()->addWeek(),
        ]);

        $this->get('/news/not-yet-public')->assertNotFound();
    }

    public function test_debug_routes_are_gone(): void
    {
        $this->get('/run-migrate')->assertNotFound();
        $this->get('/fix-composer')->assertNotFound();
    }
}
