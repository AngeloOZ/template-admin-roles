<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\ForgotPassword;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShowResetPasswordController
{
    public function __invoke(Request $request): RedirectResponse|Response
    {
        $email = $request->session()->get('password_recovery_email');
        $verified = $request->session()->get('password_recovery_verified');

        if (!$email || !$verified) {
            return redirect()->route('forgot')
                ->withErrors(['email' => 'Debes validar el código OTP primero.']);
        }

        return Inertia::render('auth/reset-password', [
            'email' => $email,
            'status' => $request->session()->get('status'),
        ]);
    }
}
