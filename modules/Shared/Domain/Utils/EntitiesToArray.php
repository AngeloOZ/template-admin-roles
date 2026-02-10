<?php

namespace Modules\Shared\Domain\Utils;

class EntitiesToArray
{
    protected array $entities;

    public function __construct(array $entities)
    {
        $this->entities = $entities;
    }

    /**
     * Ejecuta la conversión de entidades a array
     */
    public function execute(): array
    {
        return array_map(function ($entity) {
            if (method_exists($entity, 'toArray')) {
                return $entity->toArray();
            }
            
            return (array) $entity;
        }, $this->entities);
    }
}
