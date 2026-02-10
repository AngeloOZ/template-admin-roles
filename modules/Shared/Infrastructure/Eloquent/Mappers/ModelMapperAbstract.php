<?php

namespace Modules\Shared\Infrastructure\Eloquent\Mappers;

use Modules\Shared\Infrastructure\Eloquent\Exceptions\BadModelStructureToMap;
use Modules\Shared\Infrastructure\Http\Traits\ToEntitiesTrait;
use Modules\Shared\Infrastructure\Http\Traits\ToFillableArraysTrait;
use Modules\Shared\Infrastructure\Eloquent\Traits\ToFormsTrait;

abstract class ModelMapperAbstract implements ModelMapperInterface
{
    use ToEntitiesTrait;
    use ToFillableArraysTrait;
    use ToFormsTrait;

    /**
     * Cast a eloquent model to an associative php array
     *
     * @param Model $model
     * @return array
     */
    public static function modelToArray($model): array
    {
        if (is_array($model)) {
            return $model;
        }

        if (method_exists($model, 'toArray')) {
            return $model->toArray();
        }

        throw new BadModelStructureToMap();
    }
}
