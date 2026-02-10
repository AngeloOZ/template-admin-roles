<?php

namespace Modules\Roles\Infrastructure\Http\Controllers;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use Modules\Roles\Application\Services\RolesGetService;

class RolesController extends Controller
{
    public function __construct(
        protected RolesGetService $rolesGetService
    ) {}

    public function __invoke()
    {
        $roles = $this->rolesGetService->executeWithPermissions();

        return Inertia::render('roles/index', [
            'roles' => $roles,
        ]);
    }
}
