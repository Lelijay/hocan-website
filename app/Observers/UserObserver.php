<?php

namespace App\Observers;

use App\Models\User;
use App\Notifications\AccountSecurityChanged;
use App\Support\Audit;
use Illuminate\Support\Facades\DB;

class UserObserver
{
    public function created(User $user): void
    {
        Audit::record('user.created', $user, [
            'email' => $user->email,
            'administrator' => (bool) $user->is_admin,
        ], description: 'Account created for '.$user->email);
    }

    public function updated(User $user): void
    {
        $changed = array_keys($user->getChanges());
        unset($changed['updated_at'], $changed['remember_token']);

        if ($changed === []) {
            return;
        }

        if (in_array('password', $changed, true)) {
            // Record when the credential changed and end every other session:
            // a stolen cookie must not survive a password reset.
            $user->forceFill(['password_changed_at' => now()])->saveQuietly();

            DB::table('sessions')
                ->where('user_id', $user->id)
                ->when(session()->getId(), fn ($query, $id) => $query->where('id', '!=', $id))
                ->delete();

            Audit::record('user.password_changed', $user, [
                'by' => auth()->id(),
                'administrator_action' => auth()->id() !== $user->id,
            ], description: 'Password changed for '.$user->email);

            $user->notify(new AccountSecurityChanged('password'));
        }

        if (in_array('email', $changed, true)) {
            Audit::record('user.email_changed', $user, [
                'from' => $user->getOriginal('email'),
                'to' => $user->email,
                'by' => auth()->id(),
            ], description: 'Email address changed for '.$user->email);

            $user->notify(new AccountSecurityChanged('email'));
        }

        if (array_intersect($changed, ['is_admin', 'name']) !== []) {
            Audit::record('user.updated', $user, [
                'fields' => array_values(array_intersect($changed, ['name', 'is_admin'])),
                'administrator' => (bool) $user->is_admin,
            ], description: 'Account details updated for '.$user->email);
        }
    }

    public function deleted(User $user): void
    {
        Audit::record('user.deleted', null, [
            'email' => $user->email,
            'id' => $user->id,
        ], description: 'Account deleted: '.$user->email);
    }
}
