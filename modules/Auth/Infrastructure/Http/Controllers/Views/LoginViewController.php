<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\Views;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class LoginViewController
{
    public function __invoke(Request $request): Response
    {
        return Inertia::render('auth/login', [
            'canResetPassword' => true,
            'canRegister' => true,
            'status' => $request->session()->get('status'),
        ]);
    }
}
