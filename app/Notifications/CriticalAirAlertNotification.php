<?php

namespace App\Notifications;

use App\Models\Alert;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CriticalAirAlertNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly Alert $alert) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('AIRSAFI Critical Alert (S4)')
            ->line('A critical air-quality scenario (S4) has been detected.')
            ->line($this->alert->message)
            ->action('Open Dashboard', url('/dashboard'))
            ->line('Immediate action is recommended.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'alert_id' => $this->alert->id,
            'message' => $this->alert->message,
            'level' => $this->alert->level,
        ];
    }
}
