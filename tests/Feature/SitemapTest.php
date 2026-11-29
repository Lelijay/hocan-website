<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_sitemap_lists_public_pages(): void
    {
        Project::create([
            'title' => 'Child Protection Program',
            'slug' => 'child-protection-program',
            'body' => '<p>Body</p>',
            'is_published' => true,
        ]);

        News::create([
            'title' => 'A rescue story',
            'slug' => 'a-rescue-story',
            'content' => '<p>Story</p>',
            'published_at' => now()->toDateString(),
        ]);

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $body = $response->getContent();

        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $body);
        $this->assertStringContainsString('/projects/child-protection-program', $body);
        $this->assertStringContainsString('/news/a-rescue-story', $body);
        $this->assertStringContainsString('/projects</loc>', $body);
    }

    public function test_unpublished_content_is_left_out(): void
    {
        Project::create([
            'title' => 'Draft Programme',
            'slug' => 'draft-programme',
            'body' => '<p>Draft</p>',
            'is_published' => false,
        ]);

        $this->get('/sitemap.xml')->assertDontSee('draft-programme');
    }

    public function test_robots_points_at_the_sitemap_and_hides_the_admin_path(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Sitemap: https://hocan.org/sitemap.xml', $robots);
        $this->assertStringContainsString('Disallow: /manage-', $robots);
    }
}
