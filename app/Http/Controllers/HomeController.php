<?php

namespace App\Http\Controllers;

use Modules\Roles\Domain\Contracts\Repositories\ModuleRepository;

class HomeController extends Controller
{
    /**
     * Redirecciona al home o primer módulo con permiso disponible
     */
    public function __invoke(\Illuminate\Http\Request $request, ModuleRepository $moduleRepository)
    {
        $user = $request->user();
        $navigation = $this->getUserNavigation($user, $moduleRepository);

        foreach ($navigation as $module) {
            if (!empty($module['childrens'])) {
                foreach ($module['childrens'] as $submenu) {
                    if ($submenu['href'] && $user->can($submenu['permission'] ?? '')) {
                        return redirect()->route($submenu['href']);
                    }
                }
            }
        }
        return abort(404);
    }

    /**
     * Obtener navegación filtrada por permisos del usuario
     */
    private function getUserNavigation($user, ModuleRepository $moduleRepository)
    {
        $modules = $moduleRepository->allModulesForNavigation();
        $navigation = [];
        foreach ($modules as $section) {
            $childrens = [];

            foreach ($section->module->childrens ?? [] as $submodule) {
                $attributes = is_string($submodule->attributes)
                    ? json_decode($submodule->attributes, true)
                    : $submodule->attributes;

                if ($user->can($submodule->name)) {
                    $childrens[] = [
                        'href' => $attributes['href'] ?? null,
                        'permission' => $submodule->name,
                    ];
                }
            }

            if (!empty($childrens)) {
                $navigation[] = [
                    'childrens' => $childrens,
                ];
            }
        }
        return $navigation;
    }
}
