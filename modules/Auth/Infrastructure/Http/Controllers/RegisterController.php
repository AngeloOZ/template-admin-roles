<?php

namespace Modules\Auth\Infrastructure\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Application\RegisterService;
use Modules\Auth\Infrastructure\Http\Requests\RegisterRequest;

class RegisterController extends Controller
{
    public function __construct(
        private RegisterService $service
    ) {}

    public function __invoke(RegisterRequest $request): RedirectResponse
    {
        try {
            $user = $this->service->__invoke(
                $request->name,
                $request->email,
                $request->password
            );

            // Iniciar sesión automáticamente después del registro
            Auth::loginUsingId($user->getId());

            return redirect()->route('dashboard')
                ->with('success', 'Registro exitoso. ¡Bienvenido!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => $e->getMessage()]);
        }
    }
}
