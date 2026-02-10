<?php

namespace Modules\Auth\Application\Otp;

use Modules\Shared\Infrastructure\Otp\Otp;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;
use Modules\Shared\Infrastructure\Otp\Notifications\OtpNotification;
use Illuminate\Support\Facades\Notification;
use App\Models\User;

class OtpResendService
{
    /**
     * Constructor.
     *
     * @param Otp $otp
     */
    public function __construct(
        protected Otp $otp
    ) {
    }

    /**
     * Reenviar código OTP existente sin generar uno nuevo.
     *
     * @param string $email
     * @param string $template
     * @return array
     *
     * @throws OtpException
     */
    public function execute(string $email, string $template = 'login'): array
    {
        $user = User::where('email', $email)->first();
        if (!$user) {
            throw new OtpException('Usuario no registrado', 404);
        }
        
        if (!$this->otp->has($email)) {
            throw new OtpException('No hay un OTP vigente para este email. Genera uno primero.', 404);
        }

        if ($this->otp->expired($email)) {
            throw new OtpException('El OTP ha expirado. Genera uno nuevo.', 410);
        }

        $otpData = $this->otp->get($email);

        Notification::route('mail', [$email])
            ->notify(
                (new OtpNotification($otpData['token'], $template))->onQueue('mail')
            );

        activity()
            ->causedBy($user)
            ->withProperties([
                'email' => $email,
                'template' => $template,
                'action' => 'otp_resend'
            ])
            ->log('OTP reenviado');

        return [
            'message' => 'OTP reenviado al email ' . $email,
            'expires' => $otpData['expires']
        ];
    }
}
