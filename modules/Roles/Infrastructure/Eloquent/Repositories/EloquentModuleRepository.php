<?php

namespace Modules\Roles\Infrastructure\Eloquent\Repositories;

use Illuminate\Support\Facades\DB;
use Modules\Roles\Infrastructure\Eloquent\Models\Module;
use Modules\Roles\Domain\Contracts\Repositories\ModuleRepository;
use Modules\Roles\Infrastructure\Eloquent\Mappers\ModulesMapper;
use Modules\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;

class EloquentModuleRepository extends EloquentRepositoryAbstract implements ModuleRepository
{
    public function entity()
    {
        return Module::class;
    }

    public function mapper()
    {
        return ModulesMapper::class;
    }

    /**
     * Obtener módulos con sus permisos para navegación
     */
    public function allModulesForNavigation()
    {
        return $this->entity
            ->where('status', 1) // Solo módulos activos
            ->whereHas('permissions', function ($query) {
                $query->where('type', 'modulo');
            })
            ->with([
                'module' => function ($query) {
                    $query->select(
                        'id',
                        'name as permission',
                        'module_id',
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(attributes, '$.href')) as href"),
                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(attributes, '$.icon')) as icon"),
                        DB::raw('false as current'),
                        DB::raw('false as visible')
                    );
                },
                'module.childrens' => function ($query) {
                    $query->select('id', 'name', 'description', 'type', 'permission_id', 'attributes')
                          ->where('type', 'submodulo'); // Solo submódulos, NO acciones
                }
            ])
            ->select('id', 'name')
            ->get();
    }
}
