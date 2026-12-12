<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\NewsletterSubscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsletterAndNewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_visitor_can_join_the_newsletter(): void
    {
        $this->post('/newsletter', ['newsletter_email' => 'Reader@Example.com'])
            ->assertRedirect()
            ->assertSessionHas('newsletter_status');

        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'reader@example.com']);
    }

    public function test_the_same_address_is_not_stored_twice(): void
    {
        $this->post('/newsletter', ['newsletter_email' => 'reader@example.com']);
        $this->post('/newsletter', ['newsletter_email' => 'reader@example.com']);

        $this->assertSame(1, NewsletterSubscriber::count());
    }

    public function test_the_honeypot_blocks_bots(): void
    {
        $this->post('/newsletter', [
            'newsletter_email' => 'bot@example.com',
            'website' => 'https://spam.example',
        ]);

        $this->assertSame(0, NewsletterSubscriber::count());
    }

    public function test_news_can_be_filtered_by_year(): void
    {
        News::create([
            'title' => 'Old story from 2019',
            'slug' => 'old-story',
            'published_at' => '2019-05-01 09:00:00',
            'content' => 'An older update.',
        ]);

        News::create([
            'title' => 'New story from 2026',
            'slug' => 'new-story',
            'published_at' => '2026-02-10 09:00:00',
            'content' => 'A newer update.',
        ]);

        $this->get('/news?year=2019')
            ->assertOk()
            ->assertSee('Old story from 2019')
            ->assertDontSee('New story from 2026')
            ->assertSee('year=2026', false);
    }

    public function test_a_news_article_carries_open_graph_tags(): void
    {
        $post = News::create([
            'title' => 'Rescue centre opens',
            'slug' => 'rescue-centre-opens',
            'published_at' => now()->subDay(),
            'content' => 'The new centre opened this week.',
        ]);

        $this->get('/news/'.$post->slug)
            ->assertOk()
            ->assertSee('property="og:title"', false)
            ->assertSee('Rescue centre opens', false)
            ->assertSee('property="og:type" content="article"', false);
    }
}
