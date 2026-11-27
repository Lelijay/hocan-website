<?php

namespace Tests\Feature;

use App\Filament\Resources\DonationResource\Pages\ListDonations;
use App\Models\Donation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DonationAdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_an_admin_can_see_the_donations_list(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/donations')
            ->assertOk();
    }

    public function test_an_ordinary_account_cannot_see_donations(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/admin/donations')
            ->assertForbidden();
    }

    public function test_pledges_are_listed_with_their_reference(): void
    {
        $this->actingAs($this->admin());

        Donation::create([
            'reference' => 'HOCAN-TEST-0001',
            'name' => 'Grace Wanjiru',
            'phone' => '254712345678',
            'amount' => 2500,
            'currency' => 'KES',
            'payment_method' => 'mpesa',
            'status' => 'pending',
        ]);

        Livewire::test(ListDonations::class)
            ->assertCanSeeTableRecords(Donation::all())
            ->assertSee('HOCAN-TEST-0001');
    }

    public function test_pledges_cannot_be_created_from_the_panel(): void
    {
        $this->assertFalse(\App\Filament\Resources\DonationResource::canCreate());
    }
}
