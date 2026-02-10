<?php

namespace Modules\Shared\Infrastructure\Otp\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;

class OptMail extends Mailable
{
    use Queueable, SerializesModels;
    public ?string $image = null;
    public ?string $base64 = null;
    /**
     * Create a new message instance.
     * 
     * @param string $code Código OTP
     * @param string|null $template Tipo de template: login, recovery, password-reset
     * @param string|int|null $expires Minutos de expiración
     * @param string|int|null $custom_message Mensaje personalizado (legacy)
     */
    public function __construct(
        public string $code,
        public string|null $template = 'login',
        public string|int|null $expires = null,
        public string|int|null $custom_message = null
    ) {
        $this->image = Storage::disk('s3')->get('images/logo.svg');
        $this->base64 = base64_encode($this->image);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjects = [
            'login' => 'Código de autenticación',
            'recovery' => 'Código de recuperación de cuenta',
            'password-reset' => 'Código para restablecer contraseña',
        ];

        return new Envelope(
            subject: $subjects[$this->template] ?? 'Código de seguridad',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Seleccionar vista según el template
        $views = [
            'login' => 'mails.otp',
            'recovery' => 'mails.otp-recovery',
            'password-reset' => 'mails.otp-password-reset',
        ];

        $view = $views[$this->template] ?? 'mails.otp';

        return new Content(
            view: $view,
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
