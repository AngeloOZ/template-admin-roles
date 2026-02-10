<?php

namespace Modules\Roles\Infrastructure\Eloquent\Repositories;

use Modules\Roles\Infrastructure\Eloquent\Models\Module;
use Modules\Roles\Infrastructure\Eloquent\Mappers\PermissionsMapper;
use Modules\Roles\Infrastructure\Eloquent\Mappers\ModuleMapper;
use Modules\Roles\Domain\Contracts\Repositories\PermissionsRepository;
use Modules\Roles\Domain\Entities\PermissionsEntity;
use Modules\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;

class EloquentPermissionsRepository extends EloquentRepositoryAbstract implements PermissionsRepository
{
    public function entity()
    {
        return PermissionsEntity::class;
    }

    public function mapper()
    {
        return PermissionsMapper::class;
    }

    public function store(array $data)
    {
        $model = $this->entity->create($data);
        return $this->mapper->toEntity($model);
    }

    public function update(int $id, array $data)
    {
        $model = $this->entity->findOrFail($id);
        $model->update($data);
        return $this->mapper->toEntity($model->fresh());
    }

    public function getAllWithModules(?bool $status = null): array
    {
        // Traer módulos con sus permisos (eager loading)
        $modules = Module::query()
            ->with('permissions')
            ->when(!is_null($status), fn($query) => $query->where('status', $status))
            ->orderBy('order')
            ->get();

        // Transformar a estructura anidada
        return $modules->map(function ($module) {
            $moduleArray = ModuleMapper::toEntity($module)->toArray();

            // Mapear permisos del módulo
            $moduleArray['permissions'] = $module->permissions
                ->map(fn($permission) => PermissionsMapper::toEntity($permission)->toArray())
                ->toArray();

            return $moduleArray;
        })->toArray();
    }
}
