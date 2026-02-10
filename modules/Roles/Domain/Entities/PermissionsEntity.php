<?php

namespace Modules\Roles\Domain\Entities;

use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class PermissionsEntity
{
    use ArrayConvertibleTrait;

    public function __construct(
        private ?int $id = null,
        private ?string $name = null,
        private ?string $guardName = null,
        private ?string $type = null,
        private ?string $description = null,
        private ?int $moduleId = null,
        private ?int $permissionId = null,
        private ?array $attributes = null,
        private ?array $module = null,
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

    public function getGuardName(): ?string
    {
        return $this->guardName;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getModuleId(): ?int
    {
        return $this->moduleId;
    }

    public function getPermissionId(): ?int
    {
        return $this->permissionId;
    }

    public function getAttributes(): ?array
    {
        return $this->attributes;
    }

    public function getModule(): ?array
    {
        return $this->module;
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

    public function setGuardName(?string $guardName): void
    {
        $this->guardName = $guardName;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function setModuleId(?int $moduleId): void
    {
        $this->moduleId = $moduleId;
    }

    public function setPermissionId(?int $permissionId): void
    {
        $this->permissionId = $permissionId;
    }

    public function setAttributes(?array $attributes): void
    {
        $this->attributes = $attributes;
    }

    public function setModule(?array $module): void
    {
        $this->module = $module;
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