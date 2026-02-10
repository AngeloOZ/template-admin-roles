<?php

namespace Modules\Users\Infrastructure\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Users\Application\Services\UsersStoreService;
use Modules\Users\Infrastructure\Http\Requests\UsersStoreRequest;
use InvalidArgumentException;

class UsersStoreController extends Controller
{
    public function __construct(
        protected UsersStoreService $service
    ) {}

    public function __invoke(UsersStoreRequest $request)
    {
        try {
            $user = $this->service->execute($request->validated());
            return redirect()
                ->route('users.index')
                ->with('success', 'Usuario creado exitosamente');
        } catch (InvalidArgumentException $e) {
            dd($e);
            // Role validation error
            return redirect()
                ->back()
                ->withInput($request->except('password'))
                ->withErrors($e->getMessage(), 'rol');
        } catch (\Throwable $th) {
            dd($th);
            return redirect()
                ->back()
                ->withInput($request->except('password'))
                ->withErrors('Error al crear el usuario: ' . $th->getMessage(), 'message');
        }
    }
}
