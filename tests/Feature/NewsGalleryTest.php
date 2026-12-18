<?php

namespace Tests\Feature;

use App\Filament\Resources\News\Pages\EditNews;
use App\Filament\Resources\News\RelationManagers\GalleryImagesRelationManager;
use App\Models\GalleryImage;
use App\Models\News;
use App\Models\User;
use App\Support\GalleryImageProcessor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class NewsGalleryTest extends TestCase
{
    use RefreshDatabase;

    private function story(array $overrides = []): News
    {
        return News::create(array_merge([
            'title' => 'Community Day in Nakuru',
            'slug' => 'community-day-in-nakuru',
            'published_at' => now()->subDay(),
            'content' => '<p>HOCAN held a community day in Nakuru.</p>',
        ], $overrides));
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_a_story_without_a_gallery_shows_no_button_and_no_badge(): void
    {
        $story = $this->story();

        $this->get('/news/'.$story->slug)
            ->assertOk()
            ->assertDontSee('View gallery')
            ->assertDontSee(route('news.gallery', $story->slug));

        $this->get('/news')->assertOk()->assertDontSee('in gallery');
    }

    public function test_a_story_with_photos_shows_the_view_gallery_button_and_a_listing_badge(): void
    {
        $story = $this->story();
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/a.jpg']);
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/b.jpg']);
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/c.jpg', 'is_published' => false]);

        $this->get('/news/'.$story->slug)
            ->assertOk()
            ->assertSee('View gallery (2)')
            ->assertSee(route('news.gallery', $story->slug));

        $this->get('/news')->assertOk()->assertSee('2 photos in gallery');
    }

    public function test_the_gallery_page_shows_the_news_on_top_and_published_photos_in_order(): void
    {
        $story = $this->story();
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/second.jpg', 'caption' => 'Second photo', 'sort_order' => 2]);
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/first.jpg', 'caption' => 'First photo', 'sort_order' => 1]);
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/hidden.jpg', 'caption' => 'Hidden photo', 'is_published' => false]);

        $this->get('/news/'.$story->slug.'/gallery')
            ->assertOk()
            ->assertSeeInOrder([
                'HOCAN held a community day in Nakuru.',
                'Gallery',
                'First photo',
                'Second photo',
            ])
            ->assertSee('/storage/news-gallery/first.jpg')
            ->assertSee('/storage/news-gallery/thumbs/first.jpg')
            ->assertSee('id="lightbox"', false)
            ->assertSee('data-gallery-thumb', false)
            ->assertDontSee('Hidden photo');
    }

    public function test_the_gallery_page_redirects_to_the_article_when_nothing_is_published(): void
    {
        $story = $this->story();
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/x.jpg', 'is_published' => false]);

        $this->get('/news/'.$story->slug.'/gallery')
            ->assertRedirect(route('news.show', $story->slug));
    }

    public function test_an_unpublished_story_gallery_is_not_readable(): void
    {
        $story = $this->story(['published_at' => now()->addDay()]);
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/x.jpg']);

        $this->get('/news/'.$story->slug.'/gallery')->assertNotFound();
    }

    public function test_alt_text_falls_back_from_alt_to_caption_to_news_title(): void
    {
        $story = $this->story();
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/1.jpg', 'alt' => 'Explicit alt', 'caption' => 'Caption text']);
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/2.jpg', 'caption' => 'Caption text']);
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/3.jpg']);

        $photos = $story->galleryImages()->ordered()->get();

        $this->assertSame('Explicit alt', $photos[0]->altText($story->title));
        $this->assertSame('Caption text', $photos[1]->altText($story->title));
        $this->assertSame($story->title, $photos[2]->altText($story->title));
    }

    public function test_a_story_cannot_hold_more_than_twenty_photos(): void
    {
        $story = $this->story();

        for ($i = 0; $i < GalleryImage::MAX_PER_STORY; $i++) {
            GalleryImage::create(['news_id' => $story->id, 'image' => "news-gallery/p{$i}.jpg"]);
        }

        $this->expectException(ValidationException::class);
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/one-too-many.jpg']);
    }

    public function test_the_processor_makes_a_1600px_web_version_and_a_480px_thumbnail(): void
    {
        Storage::fake('public');

        $path = app(GalleryImageProcessor::class)->store(
            UploadedFile::fake()->image('portrait.jpg', 2400, 1600)
        );

        $this->assertStringStartsWith('news-gallery/', $path);
        Storage::disk('public')->assertExists($path);

        $thumb = 'news-gallery/thumbs/'.basename($path);
        Storage::disk('public')->assertExists($thumb);

        $large = getimagesizefromstring(Storage::disk('public')->get($path));
        $small = getimagesizefromstring(Storage::disk('public')->get($thumb));

        $this->assertSame(1600, $large[0]);
        $this->assertSame(480, $small[0]);
    }

    public function test_deleting_a_photo_or_a_whole_story_removes_its_files(): void
    {
        Storage::fake('public');
        $story = $this->story();

        Storage::disk('public')->put('news-gallery/keep.jpg', 'x');
        Storage::disk('public')->put('news-gallery/thumbs/keep.jpg', 'x');
        $photo = GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/keep.jpg']);

        $photo->delete();
        Storage::disk('public')->assertMissing('news-gallery/keep.jpg');
        Storage::disk('public')->assertMissing('news-gallery/thumbs/keep.jpg');

        Storage::disk('public')->put('news-gallery/one.jpg', 'x');
        Storage::disk('public')->put('news-gallery/thumbs/one.jpg', 'x');
        GalleryImage::create(['news_id' => $story->id, 'image' => 'news-gallery/one.jpg']);

        $story->delete();

        $this->assertDatabaseCount('gallery_images', 0);
        Storage::disk('public')->assertMissing('news-gallery/one.jpg');
        Storage::disk('public')->assertMissing('news-gallery/thumbs/one.jpg');
    }

    public function test_an_admin_can_open_the_gallery_section_and_add_a_photo_with_a_caption(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());
        $story = $this->story();

        $this->get('/admin/news/'.$story->id.'/edit')->assertOk();

        Livewire::test(GalleryImagesRelationManager::class, [
            'ownerRecord' => $story,
            'pageClass' => EditNews::class,
        ])
            ->assertSuccessful()
            ->callTableAction('create', data: [
                'image' => UploadedFile::fake()->image('event.jpg', 1200, 800),
                'caption' => 'Opening the new library',
                'alt' => '',
                'is_published' => true,
            ])
            ->assertHasNoTableActionErrors();

        $photo = $story->galleryImages()->first();
        $this->assertNotNull($photo);
        $this->assertSame('Opening the new library', $photo->caption);
        Storage::disk('public')->assertExists($photo->image);
        Storage::disk('public')->assertExists($photo->thumbPath());

        $this->get('/news/'.$story->slug.'/gallery')
            ->assertOk()
            ->assertSee('Opening the new library');
    }
}
