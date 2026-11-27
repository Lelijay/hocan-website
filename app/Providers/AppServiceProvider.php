<?php

namespace App\Providers;

use App\Models\Project;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Loaded directly so the content() helper exists even before the
        // composer autoloader is regenerated on a fresh server.
        require_once app_path('Support/helpers.php');
    }

    public function boot(): void
    {
        // Only force HTTPS when the configured address is already HTTPS.
        // Forcing it unconditionally broke asset links on plain HTTP hosts.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // The Projects menu appears on every page, so it is read once and
        // cached; the Project model clears this key whenever one is changed.
        View::composer('layouts.site', function ($view) {
            $projects = collect();

            try {
                if (Schema::hasTable('projects')) {
                    $projects = Cache::remember(
                        'nav.projects',
                        now()->addMinutes(10),
                        fn () => Project::published()->ordered()->get(['title', 'slug'])
                    );
                }
            } catch (Throwable $exception) {
                report($exception);
            }

            $view->with('navProjects', $projects);
        });
    }
}
