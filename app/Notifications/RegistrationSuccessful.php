<?php

namespace App\Notifications;

use App\Channels\SmsChannel;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationSuccessful extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail', SmsChannel::class];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $msg = (new MailMessage)
            ->subject('Welcome to ExperiencedFreshers.com')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your ' . $notifiable->role . ' account has been created successfully.');

        if ($notifiable->isCompany()) {
            $msg->line('Your company profile will be visible on the portal once it is approved by the administrator.');
        } else {
            $msg->line('Complete your biodata to apply for manufacturing jobs.');
        }

        return $msg->action('Go to Dashboard', route($notifiable->dashboardRoute()));
    }

    public function toSms(object $notifiable): string
    {
        return 'Welcome to ExperiencedFreshers.com. Your ' . $notifiable->role . ' account is created. Please verify your email to continue.';
    }
}
