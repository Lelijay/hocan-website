<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Tells the account holder when something about their sign-in changed. If it
 * was not them, the mail is the earliest warning they get.
 */
class AccountSecurityChanged extends Notification
{
    use Queueable;

    public function __construct(public string $what = 'password')
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->what === 'email'
            ? 'Your HOCAN admin email address was changed'
            : 'Your HOCAN admin password was changed';

        return (new MailMessage())
            ->subject($subject)
            ->greeting('Hello '.$notifiable->name)
            ->line($subject.'.')
            ->line('Time: '.now()->format('d M Y, H:i').' (Africa/Nairobi)')
            ->line('IP address: '.(request()->ip() ?? 'unknown'))
            ->line('If this was not you, contact the person who manages the website immediately and ask them to reset the account.');
    }
}
