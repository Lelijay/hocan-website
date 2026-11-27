<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

/**
 * Answers one question: is this server safe to hand to the public?
 *
 * Run it on the server after every deployment:
 *
 *     php artisan hocan:production-check
 *
 * It exits with a non-zero status if anything that would expose the site is
 * wrong, so it can be wired into a deployment script.
 */
class ProductionCheck extends Command
{
    protected $signature = 'hocan:production-check';

    protected $description = 'Check the server configuration before the site goes public';

    private int $failures = 0;

    private int $warnings = 0;

    public function handle(): int
    {
        $this->line('');
        $this->line('HOCAN production check');
        $this->line('======================');

        $this->check('Application environment is production', function () {
            return config('app.env') === 'production'
                ? [true, 'APP_ENV='.config('app.env')]
                : [false, 'APP_ENV is "'.config('app.env').'"; set APP_ENV=production'];
        });

        $this->check('Debug mode is off', function () {
            return config('app.debug') === false
                ? [true, 'APP_DEBUG=false']
                : [false, 'APP_DEBUG is on: stack traces and environment values would be shown to visitors'];
        });

        $this->check('Application key is set', function () {
            return filled(config('app.key'))
                ? [true, 'APP_KEY is set']
                : [false, 'APP_KEY is empty: run php artisan key:generate'];
        });

        $this->check('Site address uses HTTPS', function () {
            $url = (string) config('app.url');

            return str_starts_with($url, 'https://')
                ? [true, $url]
                : [false, 'APP_URL is "'.$url.'"; it must start with https://'];
        });

        $this->check('Session cookies are secure and encrypted', function () {
            $secure = (bool) config('session.secure');
            $encrypted = (bool) config('session.encrypt');

            return $secure && $encrypted
                ? [true, 'SESSION_SECURE_COOKIE=true, SESSION_ENCRYPT=true']
                : [false, 'Set SESSION_SECURE_COOKIE=true and SESSION_ENCRYPT=true'];
        });

        $this->check('Database responds', function () {
            try {
                DB::connection()->getPdo();

                return [true, 'connected to '.config('database.default')];
            } catch (Throwable $exception) {
                return [false, 'database connection failed: '.$exception->getMessage()];
            }
        });

        $this->check('Rows are actually readable', function () {
            try {
                $count = User::query()->count();

                return [true, $count.' account(s)'];
            } catch (Throwable $exception) {
                return [false, 'could not read the users table: run php artisan migrate --force'];
            }
        });

        $this->check('Public storage link exists', function () {
            $link = public_path('storage');

            if (! File::exists($link)) {
                return [false, 'missing: run php artisan storage:link (uploaded images will 404)'];
            }

            return [true, 'public/storage is present'];
        });

        $this->check('Storage and cache directories are writable', function () {
            $paths = [
                storage_path('app/public'),
                storage_path('framework/cache'),
                storage_path('framework/sessions'),
                storage_path('framework/views'),
                storage_path('logs'),
                base_path('bootstrap/cache'),
            ];

            $bad = [];

            foreach ($paths as $path) {
                if (! File::isDirectory($path) || ! is_writable($path)) {
                    $bad[] = str_replace(base_path().DIRECTORY_SEPARATOR, '', $path);
                }
            }

            return $bad === []
                ? [true, 'all writable']
                : [false, 'not writable: '.implode(', ', $bad)];
        });

        $this->check('Setup password file has been removed', function () {
            $file = storage_path('app/admin-initial-password.txt');

            return File::exists($file)
                ? [false, 'storage/app/admin-initial-password.txt still exists: delete it once you have signed in and changed the password']
                : [true, 'not present'];
        });

        $this->check('An administrator account exists', function () {
            try {
                $count = User::query()->where('is_admin', true)->count();

                return $count > 0
                    ? [true, $count.' administrator(s)']
                    : [false, 'no administrator: run php artisan hocan:make-admin you@example.org'];
            } catch (Throwable $exception) {
                return [false, 'could not check: '.$exception->getMessage()];
            }
        });

        $this->check('Payment gateways are configured', function () {
            $paystack = filled(config('services.paystack.secret_key'));
            $mpesa = filled(config('services.mpesa.consumer_key'));
            $secret = filled(config('services.mpesa.callback_secret'));

            if (! $paystack && ! $mpesa) {
                $this->warn('    Donations will not complete until a gateway is configured.');

                return [true, 'no gateway keys set (donation form still records pledges)'];
            }

            if ($mpesa && ! $secret) {
                return [false, 'M-Pesa is configured without MPESA_CALLBACK_SECRET: forged callbacks would be accepted'];
            }

            return [true, 'paystack: '.($paystack ? 'yes' : 'no').', mpesa: '.($mpesa ? 'yes' : 'no').', callback secret: '.($secret ? 'yes' : 'no')];
        });

        $this->check('Queue worker or sync driver', function () {
            $queue = config('queue.default');

            if ($queue === 'sync') {
                return [true, 'sync: email is sent during the request'];
            }

            $this->warn('    Queue is "'.$queue.'". Make sure the cron entry runs queue:work.');

            return [true, 'queue connection: '.$queue];
        });

        $this->line('');

        if ($this->failures > 0) {
            $this->error($this->failures.' check(s) failed. Do not go live until they pass.');
            if ($this->warnings > 0) {
                $this->warn($this->warnings.' warning(s).');
            }

            return self::FAILURE;
        }

        $this->info('All checks passed.');

        if ($this->warnings > 0) {
            $this->warn($this->warnings.' warning(s) to review above.');
        }

        return self::SUCCESS;
    }

    /**
     * @param  callable(): array{0: bool, 1: string}  $test
     */
    private function check(string $label, callable $test): void
    {
        [$passed, $detail] = $test();

        if ($passed) {
            $this->line('  <fg=green>PASS</> '.$label.' - <fg=gray>'.$detail.'</>');

            return;
        }

        $this->failures++;
        $this->line('  <fg=red>FAIL</> '.$label.' - '.$detail);
    }
}
