<?php

namespace Modules\Roles\Infrastructure\Eloquent\Mappers;

use Modules\Roles\Domain\Entities\ModuleEntity;
use Modules\Permissions\Infrastructure\Eloquent\Models\Module;
use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class ModuleMapper extends ModelMapperAbstract
{
    /**
     * Convert a Module model to ModuleEntity
     *
     * @param Module $model
     * @return ModuleEntity
     */
    public static function toEntity($model): ModuleEntity
    {
        return new ModuleEntity(
            id: $model->id,
            name: $model->name,
            slug: $model->slug,
            description: $model->description,
            icon: $model->icon,
            order: $model->order,
            status: $model->status,
            createdAt: $model->created_at?->format('d/m/Y H:i'),
            updatedAt: $model->updated_at?->format('d/m/Y H:i'),
        );
    }

    /**
     * Convert ModuleEntity to array for database operations
     *
     * @param $entity
     * @return array
     */
    public static function toFillableArray($entity): array
    {
        return array_filter([
            'name' => $entity->getName(),
            'slug' => $entity->getSlug(),
            'description' => $entity->getDescription(),
            'icon' => $entity->getIcon(),
            'order' => $entity->getOrder(),
            'status' => $entity->getStatus(),
        ], fn($value) => $value !== null);
    }
}
