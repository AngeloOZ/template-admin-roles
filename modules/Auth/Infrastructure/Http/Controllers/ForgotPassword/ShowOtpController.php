<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\ForgotPassword;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShowOtpController
{
    public function __invoke(Request $request): RedirectResponse|Response
    {
        $email = $request->session()->get('password_recovery_email');

        if (!$email) {
            return redirect()->route('forgot')
                ->withErrors(['email' => 'Ingresa tu correo para recibir el código de recuperación.']);
        }

        return Inertia::render('auth/otp-code', [
            'email' => $email,
            'status' => $request->session()->get('status'),
        ]);
    }
}
