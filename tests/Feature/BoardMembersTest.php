<?php

namespace Tests\Feature;

use App\Filament\Resources\BoardMemberResource\Pages\CreateBoardMember;
use App\Filament\Resources\BoardMemberResource\Pages\EditBoardMember;
use App\Models\BoardMember;
use App\Models\ContentBlock;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BoardMembersTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_the_board_section_is_hidden_until_a_member_is_published(): void
    {
        $this->get('/about')->assertOk()->assertDontSee('id="board"', false);

        BoardMember::create(['name' => 'Draft Person', 'role' => 'Member', 'is_published' => false]);

        $this->get('/about')->assertOk()->assertDontSee('Draft Person');
    }

    public function test_published_members_appear_below_the_ceo_word_in_order(): void
    {
        BoardMember::create(['name' => 'Grace Wanjiru', 'role' => 'Treasurer', 'sort_order' => 2]);
        BoardMember::create(['name' => 'John Mwangi', 'role' => 'Chairperson', 'sort_order' => 1]);
        BoardMember::create(['name' => 'Hidden Person', 'role' => 'Member', 'sort_order' => 0, 'is_published' => false]);

        $response = $this->get('/about')->assertOk();

        $response->assertSeeInOrder([
            'A Word From The CEO',
            'Board of Directors',
            'John Mwangi',
            'Chairperson',
            'Grace Wanjiru',
            'Treasurer',
        ]);
        $response->assertDontSee('Hidden Person');
    }

    public function test_a_member_without_a_photo_shows_initials(): void
    {
        BoardMember::create(['name' => 'Dr. Jane Doe', 'role' => 'Secretary']);

        $this->get('/about')
            ->assertOk()
            ->assertSee('board-initials', false)
            ->assertSee('>JD<', false);
    }

    public function test_a_member_with_a_photo_uses_the_public_storage_url(): void
    {
        BoardMember::create(['name' => 'Peter Otieno', 'role' => 'Board Member', 'photo' => 'board/peter.jpg']);

        $this->get('/about')->assertOk()->assertSee('/storage/board/peter.jpg');
    }

    public function test_heading_and_intro_are_editable_page_text(): void
    {
        ContentBlock::updateOrCreate(['key' => 'about.board.title'], ['value' => 'Our Board of Directors']);
        ContentBlock::updateOrCreate(['key' => 'about.board.intro'], ['value' => 'The board guides HOCAN.']);

        BoardMember::create(['name' => 'John Mwangi', 'role' => 'Chairperson']);

        $this->get('/about')
            ->assertOk()
            ->assertSee('Our Board of Directors')
            ->assertSee('The board guides HOCAN.');
    }

    public function test_an_admin_can_open_the_board_members_section(): void
    {
        $this->actingAs($this->admin())->get('/admin/board-members')->assertOk();
    }

    public function test_an_ordinary_account_cannot_open_the_board_members_section(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/board-members')->assertForbidden();
    }

    public function test_an_admin_can_add_a_board_member_that_appears_on_the_about_page(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateBoardMember::class)
            ->fillForm([
                'name' => 'Mary Wanjiku',
                'role' => 'Vice Chairperson',
                'bio' => 'Guides governance and safeguarding.',
                'is_published' => true,
                'sort_order' => 1,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('board_members', ['name' => 'Mary Wanjiku', 'role' => 'Vice Chairperson']);

        $this->get('/about')
            ->assertOk()
            ->assertSee('Mary Wanjiku')
            ->assertSee('Vice Chairperson')
            ->assertSee('Guides governance and safeguarding.');
    }

    public function test_an_admin_can_edit_and_unpublish_a_member(): void
    {
        $this->actingAs($this->admin());

        $member = BoardMember::create(['name' => 'Old Name', 'role' => 'Member', 'is_published' => true]);

        Livewire::test(EditBoardMember::class, ['record' => $member->getRouteKey()])
            ->fillForm(['name' => 'New Name', 'role' => 'Secretary', 'is_published' => false])
            ->call('save')
            ->assertHasNoFormErrors();

        $member->refresh();
        $this->assertSame('New Name', $member->name);
        $this->assertFalse($member->is_published);

        $this->get('/about')->assertOk()->assertDontSee('New Name');
    }
}
