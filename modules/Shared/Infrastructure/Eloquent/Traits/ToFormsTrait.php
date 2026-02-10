<?php

namespace Modules\Shared\Infrastructure\Eloquent\Traits;

trait ToFormsTrait
{
    public static function toForms($models): array
    {
        $arrays = [];
        foreach ($models as $entity) {
            $arrays[] = static::toForm($entity);
        }
        return $arrays;
    }
}
