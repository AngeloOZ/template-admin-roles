<?php

namespace App\Traits;

use stdClass;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Modules\Roles\Domain\Contracts\Repositories\ModuleRepository;
use Modules\Users\Infrastructure\Eloquent\Models\User;

trait NavigationTrait
{
    /**
     * Obtener navegación con secciones dinámicas desde BD
     * La estructura se cachea, pero los permisos se validan en tiempo real
     */
    public function navigations()
    {
        // Cachear solo la estructura de navegación (módulos y submódulos mapeados sin permisos)
        $navigationStructure = Cache::rememberForever('navigations:structure', function () {
            return collect($this->getModules())
                ->map($this->mapSectionStructure(...))
                ->values()
                ->all();
        });

        // Aplicar filtro de permisos en tiempo real (sin caché)
        return $this->filterNavigationByPermissions($navigationStructure);
    }

    /**
     * Mapear estructura de sección sin validar permisos
     */
    public function mapSectionStructure($section)
    {
        $mappedSection = new stdClass;
        $mappedSection->id = $section->id;
        $mappedSection->name = $section->name;
        $mappedSection->permission = $section->module->permission ?? '';
        $mappedSection->icon = $section->module->icon ?? 'folder';
        $mappedSection->current = false;
        
        // Mapear submódulos sin filtrado de permisos
        $mappedSection->childrens = $this->mapSubmodulesStructure($section->module->childrens ?? []);
        
        return $mappedSection;
    }

    /**
     * Mapear estructura de submódulos sin validar permisos
     */
    private function mapSubmodulesStructure($submodules)
    {
        return collect($submodules)
            ->map(function ($submodule) {
                $mapped = new stdClass;
                $mapped->id = $submodule->id;
                $mapped->name = $submodule->description;
                $mapped->permission = $submodule->name;
                
                $attributes = is_string($submodule->attributes) 
                    ? json_decode($submodule->attributes, true) 
                    : $submodule->attributes;
                
                $mapped->href = $attributes['href'] ?? null;
                $mapped->icon = $attributes['icon'] ?? 'circle';
                $mapped->current = false;
                $mapped->visible = true; // Por defecto visible, el filtro lo determina
                $mapped->childrens = [];
                
                return $mapped;
            })
            ->values()
            ->all();
    }

    /**
     * Filtrar navegación por permisos del usuario actual (sin caché)
     */
    private function filterNavigationByPermissions($navigationStructure)
    {
        /** @var User|null $user */
        $user = Auth::user();

        return collect($navigationStructure)
            ->map(function ($section) use ($user) {
                // Filtrar submódulos por permiso
                $visibleChildrens = collect($section->childrens)
                    ->filter(fn($child) => $user && $child->permission && $user->can($child->permission))
                    ->values()
                    ->all();

                $section->childrens = $visibleChildrens;
                $section->visible = count($visibleChildrens) > 0;

                return $section;
            })
            ->filter(fn($section) => $section->visible)
            ->values()
            ->all();
    }

    /**
     * Obtener módulos desde el repositorio
     */
    private function getModules()
    {
        return App::call(function (ModuleRepository $moduleRepository) {
            return $moduleRepository->allModulesForNavigation();
        });
    }
}
