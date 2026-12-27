<?php

namespace App\Notifications;

use App\Channels\SmsChannel;
use App\Models\Company;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** A company contacts a shortlisted candidate. */
class CandidateContacted extends Notification
{
    public function __construct(public Company $company, public string $subjectLine, public string $body) {}

    public function via(object $notifiable): array
    {
        return ['mail', SmsChannel::class];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->subjectLine . ' - ' . $this->company->company_name)
            ->replyTo($this->company->contact_email, $this->company->contact_person)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line($this->company->company_name . ' has shortlisted your profile and sent you this message:')
            ->line($this->body)
            ->line('Contact: ' . $this->company->contact_person . ', ' . $this->company->contact_mobile . ', ' . $this->company->contact_email);
    }

    public function toSms(object $notifiable): string
    {
        return $this->company->company_name . ' has shortlisted your profile. Contact ' . $this->company->contact_person . ' ' . $this->company->contact_mobile . '. Check your email for details.';
    }
}
