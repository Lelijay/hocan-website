<?php

namespace Tests\Feature;

use App\Filament\Resources\ContentBlockResource\Pages\EditContentBlock;
use App\Filament\Resources\ContentBlockResource\Pages\ListContentBlocks;
use App\Models\ContentBlock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ContentBlockTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    private function block(array $attributes = []): ContentBlock
    {
        return ContentBlock::create(array_merge([
            'key' => 'about.hero.title',
            'label' => 'About: page heading',
            'group' => 'About page',
            'type' => 'text',
            'value' => 'Edited heading',
        ], $attributes));
    }

    public function test_a_missing_key_falls_back_to_the_wording_in_the_template(): void
    {
        $this->assertSame('Fallback wording', content('not.a.real.key', 'Fallback wording'));
    }

    public function test_an_edited_block_reaches_the_public_page(): void
    {
        $this->get('/about')->assertSee('The voice of disadvantaged children');

        $this->block();

        $this->get('/about')->assertSee('Edited heading');
    }

    public function test_home_page_headings_come_from_the_blocks(): void
    {
        ContentBlock::create([
            'key' => 'home.news.title',
            'label' => 'Home: News heading',
            'group' => 'Home page',
            'type' => 'text',
            'value' => 'Stories from Nakuru',
        ]);

        $this->get('/')->assertSee('Stories from Nakuru');
    }

    public function test_rich_text_blocks_are_sanitised_before_they_are_stored(): void
    {
        $block = $this->block([
            'key' => 'about.who.body',
            'label' => 'About: Who we are text',
            'type' => 'richtext',
            'value' => '<p>Hello</p><script>alert(1)</script><a href="javascript:alert(2)">x</a>',
        ]);

        $this->assertStringNotContainsString('<script', $block->value);
        $this->assertStringNotContainsString('javascript:', $block->value);
        $this->assertStringContainsString('Hello', $block->value);
    }

    public function test_an_admin_can_edit_page_text_from_the_panel(): void
    {
        $this->actingAs($this->admin());

        $block = $this->block();

        Livewire::test(EditContentBlock::class, ['record' => $block->getRouteKey()])
            ->fillForm(['value' => 'A new heading written in the panel'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('A new heading written in the panel', $block->fresh()->value);
        $this->get('/about')->assertSee('A new heading written in the panel');
    }

    public function test_an_admin_can_open_the_page_text_section(): void
    {
        $this->actingAs($this->admin())->get('/admin/content-blocks')->assertOk();
    }

    public function test_an_ordinary_account_cannot_open_the_page_text_section(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/content-blocks')->assertForbidden();
    }

    public function test_blocks_cannot_be_invented_from_the_panel(): void
    {
        $this->assertFalse(\App\Filament\Resources\ContentBlockResource::canCreate());
    }
}
