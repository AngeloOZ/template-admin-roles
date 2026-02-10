<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\ForgotPassword;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Auth\Application\Otp\OtpResendService;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;

class ResendOtpController
{
    public function __construct(protected OtpResendService $otpResendService)
    {
    }

    public function __invoke(Request $request): RedirectResponse
    {
        $email = $request->session()->get('password_recovery_email');

        if (!$email) {
            return redirect()->route('forgot')
                ->withErrors(['email' => 'Ingresa tu correo para recibir el código de recuperación.']);
        }

        try {
            $this->otpResendService->execute($email, 'password-reset');

            return redirect()->back()
                ->with('status', 'Te reenviamos el código de verificación.');
        } catch (OtpException $e) {
            return redirect()->back()
                ->withErrors(['code' => $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['code' => 'No pudimos reenviar el código.']);
        }
    }
}
