<?php

namespace Modules\Auth\Application\Otp;

use Illuminate\Support\Facades\Notification;
use Modules\Shared\Infrastructure\Otp\Otp;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;
use Modules\Shared\Infrastructure\Otp\Notifications\OtpNotification;
use App\Models\User;

class OtpGenerateService {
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
     * Generar y enviar OTP para autenticación.
     *
     * @param string $email
     * @param string $template Tipo de template: login, recovery, password-reset
     * @return array
     *
     * @throws OtpException
     */
    public function execute(string $email, string $template = 'login'): array
    {
        // Buscar usuario por email
        $user = User::where('email', $email)->first();

        if (!$user) {
            activity()
                ->withProperties(['email' => $email, 'template' => $template, 'reason' => 'user_not_found'])
                ->log('OTP generation failed - user not found');
            
            throw new OtpException('Usuario no registrado', 404);
        }

        if ($this->otp->has($email)) {
            $expires = $this->otp->getExpires($email);

            activity()
                ->causedBy($user)
                ->withProperties(['email' => $email, 'reason' => 'otp_already_exists', 'expires' => $expires])
                ->log('OTP generation failed - OTP already exists');

            throw new OtpException(
                'Ya existe un código OTP vigente actualmente',
                403
            );
        }

        return $this->generateAndSendOtp($email, $user, $template);
    }

    /**
     * Generar y enviar OTP para reset de contraseña.
     *
     * @param string $email
     * @param string $template Tipo de template: recovery, password-reset
     * @return array
     *
     * @throws OtpException
     */
    public function executeForgotPassword(string $email, string $template = 'password-reset'): array
    {
        // Buscar usuario por email
        $user = User::where('email', $email)->first();

        if (!$user) {
            activity()
                ->withProperties(['email' => $email, 'template' => $template, 'reason' => 'user_not_found'])
                ->log('Forgot password OTP generation failed - user not found');
            
            throw new OtpException('Usuario no registrado', 404);
        }

        if ($this->otp->has($email)) {
            activity()
                ->causedBy($user)
                ->withProperties(['email' => $email, 'template' => $template, 'reason' => 'otp_already_exists'])
                ->log('Forgot password OTP generation failed - OTP already exists');
            
            throw new OtpException(
                'Ya existe un código OTP vigente actualmente',
                409
            );
        }

        return $this->generateAndSendOtp($email, $user, $template);
    }

    /**
     * Generar y enviar el OTP.
     *
     * @param string $email
     * @param User $user
     * @param string $template Tipo de template
     * @return array
     */
    private function generateAndSendOtp(string $email, User $user, string $template = 'login'): array
    {
        $expires = config('laravel-otp.expires');
        $token = $this->otp->setExpires($expires)->generate($email);

        // Enviar notificación con template especificado
        Notification::route('mail', [$email])
            ->notify(
                (new OtpNotification(
                    code: $token['token'],
                    expires: $expires,
                    template: $template
                ))->onQueue('mail')
            );

        activity()
            ->causedBy($user)
            ->withProperties([
                'email' => $email,
                'template' => $template,
                'action' => 'otp_generated'
            ])
            ->log('OTP generado correctamente');

        return [
            'expires' => $token['expires'],
        ];
    }
}
