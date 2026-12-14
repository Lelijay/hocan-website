<?php

namespace App\Filament\Pages;

use App\Models\HealthReport;
use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

/**
 * What the uptime monitor last saw, shown inside the admin panel.
 *
 * The monitor runs on the office PC and posts a report every 15 minutes; this
 * page reads the newest one. It holds no logic of its own so there is exactly
 * one place - the monitor - that decides what "healthy" means.
 */
class SiteHealth extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'Site health';

    protected static ?string $title = 'Site health';

    protected static string|UnitEnum|null $navigationGroup = null;

    protected static ?int $navigationSort = 90;

    protected static ?string $slug = 'site-health';

    protected string $view = 'filament.pages.site-health';

    public function getReport(): ?HealthReport
    {
        return HealthReport::latestReport();
    }

    /**
     * @return array<int, HealthReport>
     */
    public function getRecentReports(): array
    {
        return HealthReport::query()
            ->latest('checked_at')
            ->latest('id')
            ->limit(10)
            ->get()
            ->all();
    }
}
