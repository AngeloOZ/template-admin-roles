<?php

namespace Modules\Roles\Infrastructure\Eloquent\Mappers;

use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class ModulesMapper extends ModelMapperAbstract
{
    /**
     * Para navegación no necesitamos mapper complejo
     * El trait ya maneja el mapeo a stdClass
     */
    public static function toEntity($model)
    {
        return $model;
    }

    /**
     * Convertir a array fillable (no usado para navegación)
     */
    public static function toFillableArray($data): array
    {
        return [];
    }
}
