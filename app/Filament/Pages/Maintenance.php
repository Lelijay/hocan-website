<?php

namespace App\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Artisan;
use Throwable;

/**
 * Server tasks that normally need a shell.
 *
 * This hosting has no Terminal, so an administrator needs a way to clear the
 * cached config and routes after an update. Without that, a new menu item or a
 * changed .env value silently does not appear.
 */
class Maintenance extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationLabel = 'Maintenance';

    protected static ?string $title = 'Maintenance';

    protected string $view = 'filament.pages.maintenance';

    public string $output = '';

    public function mount(): void
    {
        $this->output = '';
    }

    public function clearCaches(): void
    {
        $this->run('optimize:clear', 'Caches cleared');
    }

    public function rebuildCaches(): void
    {
        $this->run('optimize', 'Caches rebuilt');
    }

    public function facts(): array
    {
        return [
            'PHP' => PHP_VERSION,
            'Application' => app()->version(),
            'Environment' => config('app.env'),
            'Debug mode' => config('app.debug') ? 'ON (should be off in production)' : 'off',
            'Timezone' => config('app.timezone'),
            'Admin path' => '/'.config('hocan.admin_path', 'admin'),
        ];
    }

    private function run(string $command, string $title): void
    {
        try {
            Artisan::call($command);
            $this->output = trim(Artisan::output()) ?: $command.' completed with no output.';

            Notification::make()->title($title)->success()->send();
        } catch (Throwable $exception) {
            $this->output = 'Failed: '.$exception->getMessage();

            Notification::make()->title('That did not work')->body($exception->getMessage())->danger()->send();
        }
    }
}
