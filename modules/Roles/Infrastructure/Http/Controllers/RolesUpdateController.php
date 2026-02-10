<?php

namespace Modules\Roles\Infrastructure\Http\Controllers;

use Modules\Roles\Application\Services\RolesUpdateService;
use Modules\Roles\Infrastructure\Http\Requests\RolesUpdateRequest;

class RolesUpdateController
{
    public function __construct(private RolesUpdateService $service) {}

    public function __invoke(RolesUpdateRequest $request, int $id)
    {
        try {
            $data = $request->validated();
            $result = $this->service->execute($id, $data);
            return redirect()->route('roles.index')
                ->with('success', "Rol '{$result['displayName']}' actualizado exitosamente");
        } catch (\Throwable $th) {
            return redirect()->back()
                ->withErrors(['message' => "No se pudo crear el rol. {$th->getMessage()}"]);
        }
    }
}
