<?php

namespace Modules\Roles\Infrastructure\Http\Controllers;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use Modules\Roles\Application\Services\RoleGetByIdService;
use Modules\Roles\Application\Services\PermissionsGetAllWithModulesService;

class RoleEditController extends Controller
{
    public function __construct(
        protected PermissionsGetAllWithModulesService $permissionsGetAllWithModulesService,
        private RoleGetByIdService $roleGetByIdService
    ) {}

    public function __invoke(int $id)
    {
        try {
            $role = $this->roleGetByIdService->execute($id);
            $modules = $this->permissionsGetAllWithModulesService->execute();


            return Inertia::render('roles/create', [
                'modules' => $modules,
                'role' => $role,
                'action' => 'edit',
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('roles.index')->withErrors('No se encontró el rol', 'message');
        } catch (\Throwable $th) {
            return redirect()->route('roles.index')
                ->with('error', "Ocurrió un error al cargar el rol para edición: " . $th->getMessage())
                ->withException($th);
        }
    }
}
