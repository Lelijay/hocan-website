<?php

namespace Tests\Feature;

use App\Models\HealthReport;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthReportTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'checked_at' => now()->toIso8601String(),
            'healthy' => true,
            'problems' => [],
            'pages' => [
                '/' => ['status' => 200, 'seconds' => 0.9],
                '/about' => ['status' => 200, 'seconds' => 0.8],
            ],
            'admin_login' => true,
            'hsts' => true,
            'certificate_days' => 60,
        ], $overrides);
    }

    public function test_it_is_refused_while_no_token_is_configured(): void
    {
        config(['services.health.token' => null]);

        $this->postJson('/health-report', $this->payload(), ['X-Health-Token' => 'anything'])
            ->assertStatus(503);

        $this->assertSame(0, HealthReport::count());
    }

    public function test_a_missing_or_wrong_token_stores_nothing(): void
    {
        config(['services.health.token' => 'correct-token']);

        $this->postJson('/health-report', $this->payload())->assertStatus(401);
        $this->postJson('/health-report', $this->payload(), ['X-Health-Token' => 'wrong-token'])->assertStatus(401);

        $this->assertSame(0, HealthReport::count());
    }

    public function test_a_report_with_the_right_token_is_stored(): void
    {
        config(['services.health.token' => 'correct-token']);

        $this->postJson('/health-report', $this->payload(), ['X-Health-Token' => 'correct-token'])
            ->assertOk()
            ->assertJsonPath('status', 'ok');

        $report = HealthReport::firstOrFail();

        $this->assertTrue($report->healthy);
        $this->assertSame(60, $report->certificateDays());
        $this->assertSame(200, $report->pages()['/']['status']);
        $this->assertFalse($report->isStale());
    }

    public function test_a_failing_report_keeps_its_problems(): void
    {
        config(['services.health.token' => 'correct-token']);

        $this->postJson('/health-report', $this->payload([
            'healthy' => false,
            'problems' => ['/contact returned 500'],
        ]), ['X-Health-Token' => 'correct-token'])->assertOk();

        $report = HealthReport::firstOrFail();

        $this->assertFalse($report->healthy);
        $this->assertSame(['/contact returned 500'], $report->problems());
    }

    public function test_a_report_older_than_45_minutes_is_stale(): void
    {
        $report = HealthReport::create([
            'checked_at' => now()->subMinutes(46),
            'healthy' => true,
            'payload' => [],
        ]);

        $this->assertTrue($report->isStale());
    }

    public function test_the_newest_report_is_the_one_the_page_shows(): void
    {
        HealthReport::create(['checked_at' => now()->subHour(), 'healthy' => false, 'payload' => ['problems' => ['old']]]);
        HealthReport::create(['checked_at' => now()->subMinutes(5), 'healthy' => true, 'payload' => ['problems' => []]]);

        $this->assertTrue(HealthReport::latestReport()->healthy);
    }

    public function test_the_site_health_page_renders_inside_the_admin_panel(): void
    {
        $admin = \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);
        $admin->forceFill(['is_admin' => true])->save();

        HealthReport::create([
            'checked_at' => now(),
            'healthy' => true,
            'payload' => $this->payload(),
        ]);

        $this->actingAs($admin->fresh())
            ->get('/admin/site-health')
            ->assertOk()
            ->assertSee('Site health')
            ->assertSee('All checks passing')
            ->assertSee('Reachable');
    }

    public function test_old_reports_beyond_the_keep_window_are_pruned(): void
    {
        config(['services.health.token' => 'correct-token']);

        for ($i = 0; $i < 3; $i++) {
            HealthReport::create(['checked_at' => now()->subMinutes(60 - $i), 'healthy' => true, 'payload' => []]);
        }

        $this->postJson('/health-report', $this->payload(), ['X-Health-Token' => 'correct-token'])->assertOk();

        $this->assertSame(4, HealthReport::count());
    }
}
