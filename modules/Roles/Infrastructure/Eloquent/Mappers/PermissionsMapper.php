<?php

namespace Modules\Roles\Infrastructure\Eloquent\Mappers;

use Modules\Roles\Domain\Entities\PermissionsEntity;
use Modules\Roles\Infrastructure\Eloquent\Models\Permission;
use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class PermissionsMapper extends ModelMapperAbstract
{
    /**
     * Convert a Permission model to PermissionsEntity
     *
     * @param Permission $model
     * @return PermissionsEntity
     */
    public static function toEntity($model): PermissionsEntity
    {
        // Asegurar que attributes sea array o null
        $attributes = $model->attributes;
        if (is_string($attributes)) {
            $attributes = json_decode($attributes, true);
        }

        // Mapear module usando ModuleMapper si está cargado
        $module = null;
        if ($model->relationLoaded('module') && $model->module) {
            $module = ModuleMapper::toEntity($model->module)->toArray();
        }

        return new PermissionsEntity(
            id: $model->id,
            name: $model->name,
            guardName: $model->guard_name,
            type: $model->type,
            description: $model->description,
            moduleId: $model->module_id,
            permissionId: $model->permission_id,
            attributes: $attributes,
            module: $module,
            createdAt: $model->created_at?->format('d/m/Y H:i'),
            updatedAt: $model->updated_at?->format('d/m/Y H:i'),
        );
    }

    /**
     * Convert PermissionsEntity to array for database operations
     *
     * @param $entity
     * @return array
     */
    public static function toFillableArray($entity): array
    {
        return array_filter([
            'name' => $entity->getName(),
            'guard_name' => $entity->getGuardName(),
            'type' => $entity->getType(),
            'description' => $entity->getDescription(),
            'module_id' => $entity->getModuleId(),
            'permission_id' => $entity->getPermissionId(),
            'attributes' => $entity->getAttributes(),
        ], fn($value) => $value !== null);
    }
}