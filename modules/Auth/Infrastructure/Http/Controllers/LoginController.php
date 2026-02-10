<?php

namespace Modules\Auth\Infrastructure\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Modules\Auth\Application\LoginService;
use Modules\Auth\Infrastructure\Http\Requests\LoginRequest;

class LoginController extends Controller
{
    public function __construct(
        private LoginService $service
    ) {}

    public function __invoke(LoginRequest $request): RedirectResponse
    {
        try {
            $this->service->execute(
                $request->email,
                $request->password,
                $request->boolean('remember', false),
            );

            return redirect()->intended(route('users.home'))
                ->with('success', '¡Bienvenido de nuevo!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => $e->getMessage()]);
        }
    }
}
