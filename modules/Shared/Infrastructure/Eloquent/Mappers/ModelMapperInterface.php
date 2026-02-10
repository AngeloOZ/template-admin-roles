<?php

namespace Modules\Shared\Infrastructure\Eloquent\Mappers;

interface ModelMapperInterface
{
    public static function toEntity($model);
    public static function toFillableArray($entity);
}