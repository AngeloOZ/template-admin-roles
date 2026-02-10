<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\ForgotPassword;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShowForgotPasswordController
{
    public function __invoke(Request $request): Response
    {
        return Inertia::render('auth/forgot-password', [
            'canResetPassword' => true,
            'canRegister' => true,
            'status' => $request->session()->get('status'),
        ]);
    }
}
