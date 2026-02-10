<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\ForgotPassword;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Auth\Application\PasswordRecoveryService;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;

class SendOtpController
{
    public function __construct(protected PasswordRecoveryService $service)
    {
    }

    public function __invoke(Request $request): RedirectResponse
    {
        try {
            $validated = $request->validate([
                'email' => ['required', 'string', 'email', 'max:255'],
            ], [
                'email.required' => 'El correo electrónico del usuario es requerido',
                'email.email' => 'El correo electrónico no tiene un formato válido',
                'email.max' => 'El correo electrónico no puede exceder 255 caracteres',
            ]);

            $this->service->sendOtp($validated['email'], 'password-reset');

            $request->session()->put('password_recovery_email', $validated['email']);
            $request->session()->put('password_recovery_verified', false);

            return redirect()->route('code')
                ->with('status', 'Te enviamos un código de verificación a tu correo.');
        } catch (OtpException $e) {
            return redirect()->back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'No pudimos enviar el código de verificación.']);
        }
    }
}
