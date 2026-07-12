<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OtpCodeNotification extends Notification
{
    public function __construct(
        public string $code,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kod Pengesahan ThreadPilot Anda')
            ->greeting('Assalamualaikum & Salam Sejahtera,')
            ->line('Kod pengesahan 6-digit anda:')
            ->line(new \Illuminate\Support\HtmlString("<h1 style=\"letter-spacing:4px;\">{$this->code}</h1>"))
            ->line('Kod ini akan tamat tempoh dalam 10 minit.')
            ->line('Jika anda tidak memohon kod ini, sila abaikan e-mel ini.');
    }
}
