<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectPageTest extends TestCase
{
    use RefreshDatabase;

    private function project(array $attributes = []): Project
    {
        return Project::create(array_merge([
            'title' => 'Child Protection Program',
            'slug' => 'child-protection-program',
            'summary' => 'Advocacy and safeguarding systems.',
            'body' => '<p>Children are protected through advocacy.</p>',
            'items' => ['Advocacy', 'Legal aid'],
            'sort_order' => 0,
            'is_published' => true,
        ], $attributes));
    }

    public function test_the_projects_page_lists_published_programmes(): void
    {
        $this->project();

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Child Protection Program')
            ->assertSee('Advocacy and safeguarding systems.');
    }

    public function test_a_programme_page_shows_its_content(): void
    {
        $this->project();

        $this->get('/projects/child-protection-program')
            ->assertOk()
            ->assertSee('Children are protected through advocacy.')
            ->assertSee('Legal aid');
    }

    public function test_an_unpublished_programme_is_hidden(): void
    {
        $this->project(['is_published' => false]);

        $this->get('/projects')->assertOk()->assertDontSee('Child Protection Program');
        $this->get('/projects/child-protection-program')->assertNotFound();
    }

    public function test_the_menu_only_lists_published_programmes(): void
    {
        $this->project();
        $this->project([
            'title' => 'Draft Programme',
            'slug' => 'draft-programme',
            'is_published' => false,
        ]);

        $response = $this->get('/');

        $response->assertSee('Child Protection Program');
        $response->assertDontSee('Draft Programme');
    }

    public function test_programme_body_cannot_smuggle_a_script_into_the_page(): void
    {
        $this->project([
            'body' => '<p>Safe text</p><script>alert("xss")</script>'
                .'<img src="x" onerror="alert(1)"><a href="javascript:alert(2)">bad link</a>',
        ]);

        $body = Project::first()->body;

        $this->assertStringNotContainsString('<script', $body);
        $this->assertStringNotContainsString('onerror', $body);
        $this->assertStringNotContainsString('javascript:', $body);
        $this->assertStringContainsString('Safe text', $body);

        $this->get('/projects/child-protection-program')
            ->assertOk()
            ->assertDontSee('alert("xss")', false)
            ->assertDontSee('onerror', false);
    }

    public function test_programmes_are_ordered_by_position(): void
    {
        $this->project(['title' => 'Second', 'slug' => 'second', 'sort_order' => 2]);
        $this->project(['title' => 'First', 'slug' => 'first', 'sort_order' => 1]);

        $titles = Project::published()->ordered()->pluck('title')->all();

        $this->assertSame(['First', 'Second'], $titles);
    }
}
