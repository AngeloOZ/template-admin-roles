<?php

namespace Modules\Shared\Domain\Entities;

use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class ProvinceStateEntity
{
    use ArrayConvertibleTrait;

    public function __construct(
        protected ?int $id,
        protected string $code,
        protected string $name,
        protected ?int $parentId = null,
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
     * Get the value of code
     */
    public function getCode()
    {
        return $this->code;
    }

    /**
     * Get the value of name
     */
    public function getName()
    {
        return $this->name;
    }


    /**
     * Get the value of parentId
     */
    public function getParentId()
    {
        return $this->parentId;
    }
}
