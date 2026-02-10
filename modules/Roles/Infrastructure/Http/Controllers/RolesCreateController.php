<?php

namespace Modules\Roles\Infrastructure\Http\Controllers;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use Modules\Roles\Application\Services\PermissionsGetAllWithModulesService;

class RolesCreateController extends Controller
{
    public function __construct(
        protected PermissionsGetAllWithModulesService $permissionsGetAllWithModulesService
    ) {}

    public function __invoke()
    {
        $modules = $this->permissionsGetAllWithModulesService->execute();

        return Inertia::render('roles/create', [
            'modules' => $modules,
            'action' => 'create',
        ]);
    }
}
