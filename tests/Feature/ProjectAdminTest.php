<?php

namespace Tests\Feature;

use App\Filament\Resources\ProjectResource\Pages\CreateProject;
use App\Filament\Resources\ProjectResource\Pages\EditProject;
use App\Filament\Resources\ProjectResource\Pages\ListProjects;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProjectAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_an_admin_can_open_the_projects_section(): void
    {
        $this->actingAs($this->admin())->get('/admin/projects')->assertOk();
    }

    public function test_an_ordinary_account_cannot_open_the_projects_section(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/projects')->assertForbidden();
    }

    public function test_an_admin_can_create_a_programme_that_appears_on_the_site(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateProject::class)
            ->fillForm([
                'title' => 'Youth Mentorship Programme',
                'slug' => 'youth-mentorship-programme',
                'summary' => 'Mentors for adolescents.',
                'body' => '<p>Mentorship runs through the year.</p><h2>How it works</h2><p>Weekly sessions.</p>',
                'items' => ['Weekly sessions', 'Holiday camps'],
                'is_published' => true,
                'sort_order' => 3,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $project = Project::firstWhere('slug', 'youth-mentorship-programme');
        $this->assertNotNull($project);

        $this->get('/projects')->assertSee('Youth Mentorship Programme');

        $this->get('/projects/youth-mentorship-programme')
            ->assertOk()
            ->assertSee('Mentorship runs through the year.')
            ->assertSee('Holiday camps');
    }

    public function test_an_admin_can_edit_a_programme(): void
    {
        $this->actingAs($this->admin());

        $project = Project::create([
            'title' => 'Old Title',
            'slug' => 'old-title',
            'summary' => 'Old summary',
            'body' => '<p>Old body</p>',
            'is_published' => true,
        ]);

        Livewire::test(EditProject::class, ['record' => $project->getRouteKey()])
            ->fillForm([
                'title' => 'New Title',
                'hero_heading' => 'A new heading',
                'body' => '<p>New body</p>',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $project->fresh();
        $this->assertSame('New Title', $fresh->title);
        $this->assertSame('A new heading', $fresh->hero_heading);
        $this->assertStringContainsString('New body', $fresh->body);
    }

    public function test_an_admin_can_delete_a_programme(): void
    {
        $this->actingAs($this->admin());

        $project = Project::create([
            'title' => 'Temporary',
            'slug' => 'temporary',
            'body' => '<p>Gone soon</p>',
            'is_published' => true,
        ]);

        Livewire::test(ListProjects::class)
            ->callTableAction('delete', $project)
            ->assertHasNoTableActionErrors();

        $this->assertNull(Project::find($project->id));
    }

    public function test_rich_text_saved_from_the_panel_is_sanitised(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateProject::class)
            ->fillForm([
                'title' => 'Unsafe',
                'slug' => 'unsafe',
                'body' => '<p>Hello</p><script>steal()</script><p onclick="evil()">World</p>',
                'is_published' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $body = Project::firstWhere('slug', 'unsafe')->body;

        $this->assertStringNotContainsString('script', $body);
        $this->assertStringNotContainsString('onclick', $body);
        $this->assertStringContainsString('Hello', $body);
        $this->assertStringContainsString('World', $body);
    }
}
