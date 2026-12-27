<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * SMS notification channel.
 * SMS_DRIVER=log writes messages to the Laravel log (development).
 * SMS_DRIVER=http posts to an SMS gateway: SMS_GATEWAY_URL, SMS_API_KEY, SMS_SENDER_ID.
 * Adjust the payload keys in send() to match the gateway you subscribe to.
 */
class SmsChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        $to = $notifiable->routeNotificationFor('sms', $notification);
        if (! $to || ! method_exists($notification, 'toSms')) {
            return;
        }

        $message = $notification->toSms($notifiable);
        $config = config('services.sms');

        if (($config['driver'] ?? 'log') !== 'http' || empty($config['url'])) {
            Log::channel(config('logging.default'))->info("[SMS to {$to}] {$message}");

            return;
        }

        try {
            Http::timeout(10)->asForm()->post($config['url'], [
                'apikey' => $config['key'],
                'sender' => $config['sender'],
                'numbers' => '91' . $to,
                'message' => $message,
            ])->throw();
        } catch (\Throwable $e) {
            Log::error('SMS sending failed: ' . $e->getMessage(), ['to' => $to]);
        }
    }
}
