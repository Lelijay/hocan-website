<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\AccountSecurityChanged;
use Illuminate\Auth\Events\Failed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_an_account_is_audited(): void
    {
        $user = User::create([
            'name' => 'New Admin',
            'email' => 'new@hocan.org',
            'password' => 'Long-Password-2026!',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'event' => 'user.created',
            'subject_id' => $user->id,
        ]);
    }

    public function test_a_password_change_ends_other_sessions_and_is_recorded(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@hocan.org',
            'password' => 'Long-Password-2026!',
        ]);

        DB::table('sessions')->insert([
            ['id' => session()->getId(), 'user_id' => $user->id, 'ip_address' => '127.0.0.1', 'user_agent' => 'test', 'payload' => '', 'last_activity' => time()],
            ['id' => 'stolen-session', 'user_id' => $user->id, 'ip_address' => '10.0.0.9', 'user_agent' => 'test', 'payload' => '', 'last_activity' => time()],
        ]);

        $user->password = 'Another-Password-2026!';
        $user->save();

        $this->assertNotNull($user->fresh()->password_changed_at);
        $this->assertDatabaseMissing('sessions', ['id' => 'stolen-session']);
        $this->assertDatabaseHas('sessions', ['id' => session()->getId()]);
        $this->assertDatabaseHas('audit_logs', ['event' => 'user.password_changed', 'subject_id' => $user->id]);
        Notification::assertSentTo($user, AccountSecurityChanged::class);
    }

    public function test_an_email_change_is_audited_and_notified(): void
    {
        Notification::fake();

        $user = User::create([
            'name' => 'Admin',
            'email' => 'old@hocan.org',
            'password' => 'Long-Password-2026!',
        ]);

        $user->email = 'new@hocan.org';
        $user->save();

        $this->assertDatabaseHas('audit_logs', ['event' => 'user.email_changed', 'subject_id' => $user->id]);
        Notification::assertSentTo($user, AccountSecurityChanged::class);
    }

    public function test_a_failed_sign_in_is_recorded_without_the_password(): void
    {
        event(new Failed('web', null, ['email' => 'nobody@hocan.org', 'password' => 'guess']));

        $entry = AuditLog::where('event', 'auth.failed')->firstOrFail();

        $this->assertSame('nobody@hocan.org', $entry->meta['email']);
        $this->assertArrayNotHasKey('password', $entry->meta);
    }

    public function test_a_successful_sign_in_is_recorded(): void
    {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@hocan.org',
            'password' => 'Long-Password-2026!',
        ]);

        auth()->login($user);

        $this->assertDatabaseHas('audit_logs', ['event' => 'auth.login', 'user_id' => $user->id]);
    }
}
