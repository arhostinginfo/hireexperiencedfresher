<?php

namespace App\Notifications;

use App\Channels\SmsChannel;
use App\Models\JobApplication;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Sent to the candidate (confirmation) and to the company (new application). */
class ApplicationSubmitted extends Notification
{
    public function __construct(public JobApplication $application) {}

    public function via(object $notifiable): array
    {
        return ['mail', SmsChannel::class];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $job = $this->application->job;

        if ($notifiable->isCompany()) {
            return (new MailMessage)
                ->subject('New application: ' . $job->job_title)
                ->line($this->application->candidate->full_name . ' has applied for ' . $job->job_title . ' (' . $job->job_location . ').')
                ->action('View Applications', route('company.jobs.applications', $job));
        }

        return (new MailMessage)
            ->subject('Application submitted: ' . $job->job_title)
            ->line('You have applied for ' . $job->job_title . ' at ' . $job->company->company_name . '.')
            ->action('Track Application Status', route('candidate.applications'));
    }

    public function toSms(object $notifiable): string
    {
        $job = $this->application->job;

        return $notifiable->isCompany()
            ? 'New application received for ' . $job->job_title . ' on ExperiencedFreshers.com.'
            : 'Your application for ' . $job->job_title . ' at ' . $job->company->company_name . ' is submitted. - ExperiencedFreshers.com';
    }
}
