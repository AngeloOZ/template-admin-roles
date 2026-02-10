<?php

namespace Modules\Shared\Infrastructure\Http\Traits;

trait ToEntitiesTrait
{
    /**
     * Convert a collection of eloquent models into an array of entities
     *
     * @param Collection $models
     * @return array
     */
    public static function toEntities($models): array
    {
        $entities = [];
        foreach ($models as $model) {
            $entities[] = static::toEntity($model);
        }
        return $entities;
    }
}
