<?php

namespace Tests\Feature;

use App\Mail\ContactFormMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_message_is_emailed_to_the_organisation(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => 'Jane Wanjiku',
            'email' => 'jane@example.com',
            'subject' => 'Volunteering',
            'message' => 'I would like to volunteer with HOCAN.',
        ])->assertRedirect();

        Mail::assertSent(ContactFormMail::class);
    }

    public function test_invalid_submission_is_rejected(): void
    {
        Mail::fake();

        $this->post('/contact', [
            'name' => '',
            'email' => 'not-an-email',
            'subject' => '',
            'message' => '',
        ])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        Mail::assertNothingSent();
    }

    public function test_mail_failure_is_handled_gracefully(): void
    {
        Mail::shouldReceive('to->send')->andThrow(new \RuntimeException('smtp down'));

        $this->post('/contact', [
            'name' => 'Jane Wanjiku',
            'email' => 'jane@example.com',
            'subject' => 'Volunteering',
            'message' => 'Please contact me.',
        ])->assertRedirect()->assertSessionHas('status');
    }
}
