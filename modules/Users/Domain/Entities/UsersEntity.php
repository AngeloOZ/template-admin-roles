<?php

namespace Modules\Users\Domain\Entities;

use Modules\Roles\Domain\Entities\RolesEntity;
use Modules\Shared\Domain\Traits\ArrayConvertibleTrait;

class UsersEntity
{
    use ArrayConvertibleTrait;

    public function __construct(
        private ?int $id = null,
        private ?string $firstName = null,
        private ?string $lastName = null,
        private ?string $email = null,
        private ?string $password = null,
        private ?string $userType = null,
        private ?string $phone = null,
        private ?string $documentType = null,
        private ?string $documentNumber = null,
        private ?string $profilePhotoUrl = null,
        private ?string $status = 'active',
        private ?\DateTime $emailVerifiedAt = null,
        private ?\DateTime $createdAt = null,
        private ?\DateTime $updatedAt = null,
        private ?\DateTime $deletedAt = null,
        private ?RolesEntity $role = null,
        private ?\Illuminate\Database\Eloquent\Model $model = null
    ) {}

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getFirstName(): ?string
    {
        return $this->firstName;
    }
    public function getLastName(): ?string
    {
        return $this->lastName;
    }
    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function getPassword(): ?string
    {
        return $this->password;
    }
    public function getUserType(): ?string
    {
        return $this->userType;
    }
    public function getPhone(): ?string
    {
        return $this->phone;
    }
    public function getDocumentType(): ?string
    {
        return $this->documentType;
    }
    public function getDocumentNumber(): ?string
    {
        return $this->documentNumber;
    }
    public function getProfilePhotoUrl(): ?string
    {
        return $this->profilePhotoUrl;
    }
    public function getStatus(): ?string
    {
        return $this->status;
    }
    public function getEmailVerifiedAt(): ?\DateTime
    {
        return $this->emailVerifiedAt;
    }
    public function getCreatedAt(): ?\DateTime
    {
        return $this->createdAt;
    }
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }
    public function getDeletedAt(): ?\DateTime
    {
        return $this->deletedAt;
    }
    public function getRole(): RolesEntity
    {
        return $this->role;
    }

    public function getModel(): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model;
    }

    public function toArray(array $omit = []): array
    {
        $new  = [
            'id' => $this->id,
            'fullName' => trim($this->firstName . ' ' . $this->lastName),
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'email' => $this->email,
            'userType' => $this->userType,
            'phone' => $this->phone,
            'documentType' => $this->documentType,
            'documentNumber' => $this->documentNumber,
            'profilePhotoUrl' => $this->profilePhotoUrl,
            'status' => $this->status,
            'emailVerifiedAt' => $this->emailVerifiedAt?->format('d/m/Y H:i'),
            'createdAt' => $this->createdAt?->format('d/m/Y H:i'),
            'updatedAt' => $this->updatedAt?->format('d/m/Y H:i'),
            'deletedAt' => $this->deletedAt?->format('d/m/Y H:i'),
            'role' => $this->role->toArray() ?? null,
        ];

        foreach ($omit as $key) {
            unset($new[$key]);
        }

        return $new;
    }

    public static function toFillableArray($entity): array
    {
        return [
            'first_name' => $entity->getFirstName(),
            'last_name' => $entity->getLastName(),
            'email' => $entity->getEmail(),
            'password' => $entity->getPassword(),
            'user_type' => $entity->getUserType(),
            'phone' => $entity->getPhone(),
            'document_type' => $entity->getDocumentType(),
            'document_number' => $entity->getDocumentNumber(),
            'profile_photo_url' => $entity->getProfilePhotoUrl(),
            'status' => $entity->getStatus(),
        ];
    }
}
