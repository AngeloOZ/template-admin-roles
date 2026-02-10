<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\ForgotPassword;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Auth\Application\PasswordRecoveryService;
use Modules\Auth\Infrastructure\Http\Requests\PasswordRecoveryResetRequest;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;

class ResetPasswordController
{
    public function __construct(protected PasswordRecoveryService $service)
    {
    }

    public function __invoke(PasswordRecoveryResetRequest $request): RedirectResponse
    {
        $email = $request->session()->get('password_recovery_email');
        $verified = $request->session()->get('password_recovery_verified');

        if (!$email || !$verified) {
            return redirect()->route('forgot')
                ->withErrors(['email' => 'Debes validar el código OTP primero.']);
        }

        try {
            $this->service->resetPassword($email, $request->validated()['password'], null, true);

            $request->session()->forget([
                'password_recovery_email',
                'password_recovery_verified',
            ]);

            return redirect()->route('login')
                ->with('status', 'Contraseña actualizada correctamente.');
        } catch (OtpException $e) {
            return redirect()->back()
                ->withErrors(['password' => $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['password' => 'No pudimos restablecer la contraseña.']);
        }
    }
}
