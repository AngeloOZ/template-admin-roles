<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\ForgotPassword;

use Illuminate\Http\RedirectResponse;
use Modules\Auth\Application\PasswordRecoveryService;
use Modules\Auth\Infrastructure\Http\Requests\OtpValidateRequest;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;

class VerifyOtpController
{
    public function __construct(protected PasswordRecoveryService $service)
    {
    }

    public function __invoke(OtpValidateRequest $request): RedirectResponse
    {
        try {
            $this->service->verifyOtp(
                $request->validated()['email'],
                $request->validated()['code']
            );

            $request->session()->put('password_recovery_email', $request->validated()['email']);
            $request->session()->put('password_recovery_verified', true);

            return redirect()->route('newpassword')
                ->with('status', 'Código validado correctamente. Crea tu nueva contraseña.');
        } catch (OtpException $e) {
            return redirect()->back()
                ->withErrors(['code' => $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['code' => 'No pudimos validar el código.']);
        }
    }
}
