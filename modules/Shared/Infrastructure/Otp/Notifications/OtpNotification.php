<?php

namespace Modules\Shared\Infrastructure\Otp\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\Shared\Infrastructure\Otp\Mail\OptMail;

class OtpNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @param string $code Código OTP
     * @param string|null $template Tipo de template: login, recovery, password-reset
     * @param string|int|null $expires Minutos de expiración
     * @param string|int|null $message Mensaje personalizado (legacy)
     * @return void
     */
    public function __construct(
        protected string|int $code,
        protected string|null $template = 'login',
        protected string|int|null $expires = null,
        protected string|int|null $message = null
    ) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): OptMail
    {
        $mail = new OptMail(
            code: $this->code,
            expires: $this->expires,
            template: $this->template
        );

        $to = null;

        if (method_exists($notifiable, 'routeNotificationFor')) {
            $to = $notifiable->routeNotificationFor('mail');
        }

        if (!$to && property_exists($notifiable, 'email')) {
            $to = $notifiable->email;
        }

        if (is_array($to)) {
            $to = $to[0] ?? null;
        }

        if ($to) {
            $mail->to($to);
        }

        return $mail;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
