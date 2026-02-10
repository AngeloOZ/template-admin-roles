<?php

namespace Modules\Auth\Infrastructure\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function __construct() {}

    public function __invoke(): RedirectResponse
    {
        try {
            Auth::logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('auth.login');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['logout' => 'Error al cerrar sesión. Por favor, inténtelo de nuevo.']);
        }
    }
}
