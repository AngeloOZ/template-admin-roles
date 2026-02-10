<?php

namespace Modules\Shared\Infrastructure\Eloquent\Mappers;

use Modules\Shared\Domain\Entities\ProvinceStateEntity;
use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class ProvinceStateMapper extends ModelMapperAbstract
{
    public static function toEntity($model): ProvinceStateEntity
    {
        $provinceState = self::modelToArray($model);
        return new ProvinceStateEntity(
            $provinceState['id'],
            $provinceState['code'],
            $provinceState['name'],
            $provinceState['parent_id'],
        );
    }

    public static function toFillableArray($entity)
    {
        if (!$entity instanceof ProvinceStateEntity) {
            throw new \InvalidArgumentException('Expected ProvinceStateEntity object.');
        }
        return [
            'name' => $entity->getName(),
            'code' => $entity->getCode(),
            'parent_id' => $entity->getParentId(),
        ];
    }
}
