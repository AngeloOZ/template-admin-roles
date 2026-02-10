<?php

namespace Modules\Auth\Application;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Modules\Auth\Application\Otp\OtpGenerateService;
use Modules\Auth\Application\Otp\OtpValidateService;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;

class PasswordRecoveryService
{
    public function __construct(
        protected OtpGenerateService $otpGenerateService,
        protected OtpValidateService $otpValidateService
    ) {}

    /**
     * Genera y envía OTP para recuperación de contraseña.
     */
    public function sendOtp(string $email, string $template = 'password-reset'): array
    {
        return $this->otpGenerateService->executeForgotPassword($email, $template);
    }

    /**
     * Valida el OTP recibido.
     */
    public function verifyOtp(string $email, string|int $code): void
    {
        $this->otpValidateService->execute($email, $code);
    }

    /**
     * Restablece la contraseña de un usuario.
     */
    public function resetPassword(
        string $email,
        string $password,
        ?string $code = null,
        bool $otpVerified = false
    ): void {
        // Verificar que el email fue verificado en el endpoint anterior
        $verificationKey = 'otp_verified_' . md5($email);
        
        if (!Cache::has($verificationKey)) {
            throw new OtpException('Debes validar el código OTP antes de restablecer tu contraseña', 403);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            throw new OtpException('Usuario no registrado', 404);
        }

        $user->forceFill([
            'password' => Hash::make($password),
        ])->save();

        // Limpiar el token de verificación después del reset exitoso
        Cache::forget($verificationKey);

        activity()
            ->causedBy($user)
            ->withProperties([
                'email' => $email,
                'action' => 'password_reset',
            ])
            ->log('Contraseña restablecida correctamente');
    }
}
