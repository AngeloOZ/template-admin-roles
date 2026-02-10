<?php

namespace Modules\Roles\Domain\Entities;

use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class ModuleEntity
{
    use ArrayConvertibleTrait;

    public function __construct(
        private ?int $id = null,
        private ?string $name = null,
        private ?string $slug = null,
        private ?string $description = null,
        private ?string $icon = null,
        private ?int $order = null,
        private ?bool $status = null,
        private ?string $createdAt = null,
        private ?string $updatedAt = null,
    ) {}

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getOrder(): ?int
    {
        return $this->order;
    }

    public function getStatus(): ?bool
    {
        return $this->status;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    // Setters
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function setSlug(?string $slug): void
    {
        $this->slug = $slug;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function setIcon(?string $icon): void
    {
        $this->icon = $icon;
    }

    public function setOrder(?int $order): void
    {
        $this->order = $order;
    }

    public function setStatus(?bool $status): void
    {
        $this->status = $status;
    }

    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function setUpdatedAt(?string $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }
}
