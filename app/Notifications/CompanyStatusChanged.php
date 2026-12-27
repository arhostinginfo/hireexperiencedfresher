<?php

namespace App\Notifications;

use App\Channels\SmsChannel;
use App\Models\Company;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CompanyStatusChanged extends Notification
{
    public function __construct(public Company $company) {}

    public function via(object $notifiable): array
    {
        return ['mail', SmsChannel::class];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $msg = (new MailMessage)->subject('Company profile ' . $this->company->status . ' - ExperiencedFreshers.com');

        if ($this->company->isApproved()) {
            return $msg->line('Your company profile "' . $this->company->company_name . '" has been approved and is now public.')
                ->line('You can now post employee requirements and search candidates.')
                ->action('Go to Dashboard', route('company.dashboard'));
        }

        return $msg->line('Your company profile "' . $this->company->company_name . '" was not approved.')
            ->line('Reason: ' . ($this->company->rejection_reason ?: 'Not specified'))
            ->line('Please update your profile and contact the administrator.');
    }

    public function toSms(object $notifiable): string
    {
        return 'Your company profile on ExperiencedFreshers.com has been ' . $this->company->status . '.';
    }
}
