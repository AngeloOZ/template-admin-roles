<?php

namespace Modules\Auth\Application\Otp;

use Modules\Shared\Infrastructure\Otp\Otp;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class OtpValidateService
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
     * Validar un código OTP.
     *
     * @param string $email
     * @param string|int $code
     * @return array
     *
     * @throws OtpException
     */
    public function execute(string $email, string|int $code): array
    {
        // Buscar usuario por email
        $user = User::where('email', $email)->first();

        if (!$user) {
            activity()
                ->withProperties(['email' => $email, 'code' => $code, 'reason' => 'user_not_found'])
                ->log('OTP validation failed - user not found');
            
            throw new OtpException('Usuario no registrado', 404);
        }

        // Validar el código OTP
        $response = $this->otp->validate($email, $code);

        // Manejo de errores
        if (!$response->status) {
            $message = match ($response->message) {
                Otp::OTP_EMPTY => 'No existe código OTP para este usuario',
                Otp::OTP_EXPIRED => 'El código OTP ha expirado',
                Otp::OTP_INVALID => 'El código es incorrecto',
                default => 'Error desconocido al validar OTP'
            };

            $statusCode = match ($response->message) {
                Otp::OTP_EMPTY => 404,
                Otp::OTP_EXPIRED => 410,
                Otp::OTP_INVALID => 401,
                default => 500
            };

            // Registrar intento fallido
            activity()
                ->causedBy($user)
                ->withProperties([
                    'email' => $email,
                    'reason' => $response->message,
                    'action' => 'otp_validation_failed'
                ])
                ->log('OTP validation failed: ' . $message);

            throw new OtpException($message, $statusCode);
        }

        // Registrar validación exitosa
        activity()
            ->causedBy($user)
            ->withProperties([
                'email' => $email,
                'action' => 'otp_validated_success'
            ])
            ->log('OTP validado correctamente');

        // Guardar en caché que el email fue verificado (válido por 15 minutos)
        $verificationKey = 'otp_verified_' . md5($email);
        Cache::put($verificationKey, true, now()->addMinutes(15));

        return [];
    }
}
