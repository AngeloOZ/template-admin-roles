<?php

namespace Modules\Roles\Domain\Entities;

use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class RolesEntity
{
    use ArrayConvertibleTrait;

    public function __construct(
        private ?int $id = null,
        private ?string $name = null,
        private ?string $guardName = null,
        private ?string $displayName = null,
        private ?string $description = null,
        private ?string $type = null,
        private ?array $permissions = [],
        private ?string $createdAt = null,
        private ?string $updatedAt = null,
        private ?string $deletedAt = null,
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

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function getPermissions(): ?array
    {
        return $this->permissions;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    public function getDeletedAt(): ?string
    {
        return $this->deletedAt;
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

    public function setDisplayName(?string $displayName): void
    {
        $this->displayName = $displayName;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }

    public function setPermissions(?array $permissions): void
    {
        $this->permissions = $permissions;
    }

    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function setUpdatedAt(?string $updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    public function setDeletedAt(?string $deletedAt): void
    {
        $this->deletedAt = $deletedAt;
    }
}
