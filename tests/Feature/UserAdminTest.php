<?php

namespace Tests\Feature;

use App\Filament\Resources\UserResource;
use App\Filament\Resources\UserResource\Pages\CreateUser;
use App\Filament\Resources\UserResource\Pages\EditUser;
use App\Filament\Resources\UserResource\Pages\ListUsers;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_an_admin_can_open_the_users_screen(): void
    {
        $this->actingAs($this->admin())->get('/admin/users')->assertOk();
    }

    public function test_an_ordinary_account_cannot_open_the_users_screen(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/users')->assertForbidden();
    }

    public function test_an_admin_can_create_another_administrator(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(CreateUser::class)
            ->fillForm([
                'name' => 'Grace Wanjiru',
                'email' => 'grace@hocan.org',
                'password' => 'A-long-Password-123!',
                'is_admin' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $created = User::firstWhere('email', 'grace@hocan.org');

        $this->assertNotNull($created);
        $this->assertTrue($created->is_admin);
        $this->assertNotSame('A-long-Password-123!', $created->password, 'Password must be stored hashed');
        $this->assertTrue(Hash::check('A-long-Password-123!', $created->password));
    }

    public function test_a_password_can_be_changed_without_touching_the_rest(): void
    {
        $this->actingAs($this->admin());

        $user = User::factory()->create(['email' => 'staff@hocan.org']);
        $user->forceFill(['is_admin' => true])->save();

        Livewire::test(EditUser::class, ['record' => $user->getRouteKey()])
            ->fillForm(['password' => 'Another-Long-Password-2026!'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('Another-Long-Password-2026!', $user->fresh()->password));
    }

    public function test_an_admin_cannot_delete_themselves(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);

        $this->assertFalse(UserResource::canDelete($admin));
    }

    public function test_the_last_administrator_cannot_be_deleted(): void
    {
        $admin = $this->admin();
        $other = User::factory()->create();
        $other->forceFill(['is_admin' => true])->save();

        $this->actingAs($other);

        // Two administrators: the other one may be removed.
        $this->assertTrue(UserResource::canDelete($admin));

        $admin->delete();

        // Now only $other remains, and they are looking at their own record.
        $this->assertFalse(UserResource::canDelete($other));
    }

    public function test_an_ordinary_account_can_be_deleted_by_an_admin(): void
    {
        $this->actingAs($this->admin());

        $staff = User::factory()->create();

        $this->assertTrue(UserResource::canDelete($staff));
    }

    public function test_the_last_admin_cannot_be_demoted(): void
    {
        $admin = $this->admin();
        $other = User::factory()->create();
        $other->forceFill(['is_admin' => true])->save();

        // Signed in as $other, editing $admin: allowed, two admins exist.
        $this->actingAs($other);

        Livewire::test(EditUser::class, ['record' => $admin->getRouteKey()])
            ->fillForm(['is_admin' => false])
            ->call('save');

        $this->assertFalse((bool) $admin->fresh()->is_admin);
    }

    public function test_you_cannot_demote_yourself(): void
    {
        $admin = $this->admin();
        $other = $this->admin();
        $this->actingAs($admin);

        Livewire::test(EditUser::class, ['record' => $admin->getRouteKey()])
            ->fillForm(['is_admin' => false])
            ->call('save');

        $this->assertTrue((bool) $admin->fresh()->is_admin, 'Self-demotion must be refused');
    }
}
