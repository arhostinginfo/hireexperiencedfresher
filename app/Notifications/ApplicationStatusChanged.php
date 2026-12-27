<?php

namespace App\Notifications;

use App\Channels\SmsChannel;
use App\Models\JobApplication;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusChanged extends Notification
{
    public function __construct(public JobApplication $application) {}

    public function via(object $notifiable): array
    {
        return ['mail', SmsChannel::class];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $job = $this->application->job;

        return (new MailMessage)
            ->subject('Application update: ' . $job->job_title)
            ->line('The status of your application for ' . $job->job_title . ' at ' . $job->company->company_name . ' is now: ' . $this->application->statusLabel() . '.')
            ->action('Track Application Status', route('candidate.applications'));
    }

    public function toSms(object $notifiable): string
    {
        return 'Your application for ' . $this->application->job->job_title . ' is now ' . $this->application->statusLabel() . '. - ExperiencedFreshers.com';
    }
}
