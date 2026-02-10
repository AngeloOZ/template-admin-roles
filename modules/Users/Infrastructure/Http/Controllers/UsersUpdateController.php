<?php

namespace Modules\Users\Infrastructure\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Users\Application\Services\UsersUpdateService;
use Modules\Users\Infrastructure\Http\Requests\UsersUpdateRequest;

class UsersUpdateController extends Controller
{
    public function __construct(
        protected UsersUpdateService $service
    ) {}

    public function __invoke($id, UsersUpdateRequest $request)
    {
        try {
            $this->service->execute($id, $request->validated());

            return redirect()
                ->route('users.index')
                ->with('success', 'Usuario actualizado exitosamente');
        } catch (\Throwable $th) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors('Error al actualizar el usuario: ' . $th->getMessage(), 'error');
        }
    }
}
