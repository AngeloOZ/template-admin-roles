<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\Views;

use Inertia\Inertia;
use Inertia\Response;

class RegisterViewController
{
    public function __invoke(): Response
    {
        return Inertia::render('auth/register');
    }
}
