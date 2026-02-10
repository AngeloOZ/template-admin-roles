<?php

namespace Modules\Shared\Infrastructure\Eloquent\Traits;

trait ToFillableArraysTrait
{
    public static function toFillableArrays($entities): array
    {
        $arrays = [];
        foreach ($entities as $entity) {
            $arrays[] = static::toFillableArray($entity);
        }
        return $arrays;
    }
}
