<?php

namespace Modules\Roles\Infrastructure\Eloquent\Mappers;

use Modules\Roles\Domain\Entities\RolesEntity;
use Modules\Roles\Infrastructure\Eloquent\Models\Role;
use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class RolesMapper extends ModelMapperAbstract
{
    /**
     * Convert a Role model to RolesEntity
     *
     * @param Role $model
     * @return RolesEntity
     */
    public static function toEntity($model): RolesEntity
    {
        $permissions = null;
        if ($model->relationLoaded('permissions') && $model->permissions) {
            $permissions = PermissionsMapper::toEntities($model->permissions);
        }

        return new RolesEntity(
            id: $model->id,
            name: $model->name,
            guardName: $model->guard_name,
            displayName: $model->display_name,
            description: $model->description,
            type: $model->type,
            permissions: $permissions,
            createdAt: $model->created_at?->format('d/m/Y H:i'),
            updatedAt: $model->updated_at?->format('d/m/Y H:i'),
            deletedAt: $model->deleted_at?->format('d/m/Y H:i'),
        );
    }

    /**
     * Convert RolesEntity to array for database operations
     *
     * @param RolesEntity $entity
     * @return array
     */
    public static function toFillableArray($entity): array
    {
        if (!$entity instanceof RolesEntity) {
            throw new \InvalidArgumentException('Expected RolesEntity object.');
        }

        return array_filter([
            'name' => $entity->getName(),
            'guard_name' => $entity->getGuardName(),
            'display_name' => $entity->getDisplayName(),
            'description' => $entity->getDescription(),
            'type' => $entity->getType(),
            'permissions' => $entity->getPermissions(),
        ], fn($value) => $value !== null);
    }
}
