<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeAdmin extends Command
{
    protected $signature = 'hocan:make-admin {email} {--name=} {--password=}';

    protected $description = 'Create an administrator account, or promote an existing user';

    public function handle(): int
    {
        $email = (string) $this->argument('email');
        $user = User::firstWhere('email', $email);

        if ($user) {
            $user->forceFill(['is_admin' => true])->save();
            $this->info("Promoted existing user {$email} to administrator.");

            return self::SUCCESS;
        }

        $password = (string) ($this->option('password') ?: Str::password(20));

        $user = User::create([
            'name' => $this->option('name') ?: Str::headline(Str::before($email, '@')),
            'email' => $email,
            'password' => $password,
        ]);

        // is_admin is intentionally not mass assignable.
        $user->forceFill(['is_admin' => true])->save();

        $this->info("Created administrator {$email}.");
        $this->line("Password: {$password}");
        $this->warn('Store this password somewhere safe, then change it after the first login.');

        return self::SUCCESS;
    }
}
