<?php

namespace Tests\Feature;

use App\Filament\Resources\News\Pages\CreateNews;
use App\Filament\Resources\News\Pages\EditNews;
use App\Filament\Resources\News\Pages\ListNews;
use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NewsAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_an_admin_can_open_the_news_section(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/news')
            ->assertOk();
    }

    public function test_an_admin_can_publish_an_article_that_appears_on_the_public_site(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateNews::class)
            ->fillForm([
                'title' => 'New Rescue Centre Opens In Nakuru',
                'published_at' => now()->toDateString(),
                'content' => '<p>HOCAN has opened a new rescue centre in Nakuru.</p>',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $news = News::firstWhere('slug', 'new-rescue-centre-opens-in-nakuru');

        $this->assertNotNull($news, 'The article was not saved with a generated slug.');

        $this->get('/news')->assertSee('New Rescue Centre Opens In Nakuru');
        $this->get('/news/'.$news->slug)->assertOk()->assertSee('new rescue centre in Nakuru');
    }

    public function test_an_admin_can_edit_an_article(): void
    {
        $this->actingAs($this->admin());

        $news = News::create([
            'title' => 'Original Title',
            'slug' => 'original-title',
            'content' => '<p>Original body.</p>',
            'published_at' => now()->toDateString(),
        ]);

        Livewire::test(EditNews::class, ['record' => $news->getRouteKey()])
            ->fillForm(['title' => 'Corrected Title'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Corrected Title', $news->fresh()->title);
    }

    public function test_an_admin_can_delete_an_article(): void
    {
        $this->actingAs($this->admin());

        $news = News::create([
            'title' => 'Withdrawn Article',
            'slug' => 'withdrawn-article',
            'content' => '<p>Withdrawn.</p>',
            'published_at' => now()->toDateString(),
        ]);

        Livewire::test(ListNews::class)
            ->callTableAction('delete', $news)
            ->assertHasNoTableActionErrors();

        $this->assertNull(News::find($news->id));
    }
}
