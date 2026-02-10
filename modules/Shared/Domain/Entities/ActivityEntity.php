<?php

namespace Modules\Shared\Domain\Entities;

use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class ActivityEntity
{
    use ArrayConvertibleTrait;
    public function __construct(
        protected ?int $id,
        protected string $logName,
        protected string $description,
        protected string $event,
        protected object|array $properties = [],
    ) {
    }

    /**
     * Get the value of id
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Get the value of logName
     */
    public function getLogName()
    {
        return $this->logName;
    }

    /**
     * Get the value of description
     */
    public function getDescription()
    {
        return $this->description;
    }

    /**
     * Get the value of event
     */
    public function getEvent()
    {
        return $this->event;
    }


    /**
     * Get the value of properties
     */
    public function getProperties()
    {
        return $this->properties;
    }
}
