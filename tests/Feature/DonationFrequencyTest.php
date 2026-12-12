<?php

namespace Tests\Feature;

use App\Models\Donation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DonationFrequencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_one_time_pledge_is_stored_by_default(): void
    {
        $this->post('/donations/donation-form', [
            'name' => 'Mary',
            'email' => 'mary@example.com',
            'amount' => 500,
            'purpose' => 'Where it is needed most',
        ])->assertRedirect();

        $donation = Donation::firstOrFail();

        $this->assertSame(Donation::FREQUENCY_ONE_TIME, $donation->frequency);
        $this->assertFalse($donation->is_recurring);
    }

    public function test_a_monthly_pledge_is_flagged_as_recurring(): void
    {
        $this->post('/donations/donation-form', [
            'name' => 'Mary',
            'email' => 'mary@example.com',
            'amount' => 500,
            'frequency' => 'monthly',
            'purpose' => 'Education support',
        ])->assertRedirect();

        $donation = Donation::firstOrFail();

        $this->assertSame(Donation::FREQUENCY_MONTHLY, $donation->frequency);
        $this->assertTrue($donation->is_recurring);
    }

    public function test_a_frequency_must_be_one_of_the_offered_ones(): void
    {
        $this->post('/donations/donation-form', [
            'name' => 'Mary',
            'email' => 'mary@example.com',
            'amount' => 500,
            'frequency' => 'weekly',
            'purpose' => 'Where it is needed most',
        ])->assertSessionHasErrors('frequency');

        $this->assertSame(0, Donation::count());
    }
}
