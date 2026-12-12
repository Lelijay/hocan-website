<?php

namespace App\Providers;

use App\Models\Project;
use App\Models\User;
use App\Observers\UserObserver;
use App\Support\Audit;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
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
        // One password policy for the whole application. NIST SP 800-63B and
        // OWASP ASVS both favour length over forced rotation; 12 characters
        // with classes is the baseline here.
        Password::defaults(fn () => Password::min(12)->mixedCase()->numbers()->symbols());

        User::observe(UserObserver::class);

        Event::listen(Login::class, function (Login $event) {
            Audit::record('auth.login', $event->user, ['guard' => $event->guard], $event->user->getAuthIdentifier(),
                'Signed in: '.$event->user->email);
        });

        Event::listen(Failed::class, function (Failed $event) {
            Audit::record('auth.failed', null, [
                'email' => $event->credentials['email'] ?? null,
                'guard' => $event->guard,
            ], description: 'Failed sign-in attempt');
        });

        Event::listen(Logout::class, function (Logout $event) {
            if ($event->user) {
                Audit::record('auth.logout', $event->user, ['guard' => $event->guard], $event->user->getAuthIdentifier(),
                    'Signed out: '.$event->user->email);
            }
        });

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
