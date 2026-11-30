<?php

namespace Tests\Feature;

use App\Filament\Pages\Maintenance;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MaintenancePageTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_an_admin_can_open_the_maintenance_screen(): void
    {
        $this->actingAs($this->admin())->get('/admin/maintenance')->assertOk();
    }

    public function test_an_ordinary_account_cannot_open_it(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/maintenance')->assertForbidden();
    }

    public function test_clearing_caches_from_the_screen_produces_output(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(Maintenance::class)
            ->call('clearCaches')
            ->assertSet('output', fn ($value) => is_string($value) && $value !== '');
    }

    public function test_the_screen_reports_the_environment(): void
    {
        $this->actingAs($this->admin());

        $facts = Livewire::test(Maintenance::class)->instance()->facts();

        $this->assertArrayHasKey('PHP', $facts);
        $this->assertArrayHasKey('Environment', $facts);
        $this->assertSame(PHP_VERSION, $facts['PHP']);
    }
}
