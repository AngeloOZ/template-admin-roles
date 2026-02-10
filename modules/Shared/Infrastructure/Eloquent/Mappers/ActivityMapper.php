<?php

namespace Modules\Shared\Infrastructure\Eloquent\Mappers;

use Modules\Shared\Domain\Entities\ActivityEntity;
use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;
use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class ActivityMapper extends ModelMapperAbstract
{
    use ArrayConvertibleTrait;
    public static function toEntity($model): ActivityEntity
    {
        $activity = self::modelToArray($model);
        // dd($activity);
        return new ActivityEntity(
            $activity['id'],
            $activity['log_name'],
            $activity['description'],
            $activity['event'],
            $activity['properties'],
        );
    }
    public static function toFillableArray($entity)
    {
        if (!$entity instanceof ActivityEntity) {
            throw new \InvalidArgumentException('Expected ActivityEntity object.');
        }
        return [
            'log_name' => $entity->getLogName(),
            'description' => $entity->getDescription(),
        ];
    }
}
