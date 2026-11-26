<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_a_normal_account_cannot_open_the_panel(): void
    {
        $user = User::create([
            'name' => 'Normal User',
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $this->assertFalse((bool) $user->fresh()->is_admin);
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_an_administrator_can_open_the_panel(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin->fresh())->get('/admin')->assertOk();
    }

    public function test_is_admin_cannot_be_mass_assigned(): void
    {
        $user = User::create([
            'name' => 'Sneaky',
            'email' => 'sneaky@example.com',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $this->assertFalse($user->fresh()->is_admin);
    }
}
