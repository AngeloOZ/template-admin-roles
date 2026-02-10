<?php

namespace Modules\Users\Infrastructure\Eloquent\Mappers;

use Modules\Roles\Infrastructure\Eloquent\Mappers\RolesMapper;
use Modules\Users\Domain\Entities\UsersEntity;
use Modules\Users\Infrastructure\Eloquent\Models\User;
use Modules\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class UsersMapper extends ModelMapperAbstract
{
    /**
     * Convierte un Model Eloquent a Domain Entity
     */
    public static function toEntity($model): UsersEntity
    {
        // Mapear relaciones
        $roles = null;

        if ($model->roles && $model->roles->isNotEmpty()) {
            $roles = RolesMapper::toEntity($model->roles[0]);
            // $roles = $roles->toArray();
        }

        return new UsersEntity(
            id: $model->id ?? null,
            firstName: $model->first_name ?? null,
            lastName: $model->last_name ?? null,
            email: $model->email ?? null,
            password: $model->password ?? null,
            userType: $model->user_type?->value ?? $model->user_type,
            phone: $model->phone ?? null,
            documentType: $model->document_type?->value ?? $model->document_type,
            documentNumber: $model->document_number ?? null,
            profilePhotoUrl: $model->profile_photo_url ?? null,
            status: $model->status ?? 'active',
            emailVerifiedAt: $model->email_verified_at ? new \DateTime($model->email_verified_at) : null,
            createdAt: $model->created_at ? new \DateTime($model->created_at) : null,
            updatedAt: $model->updated_at ? new \DateTime($model->updated_at) : null,
            deletedAt: $model->deleted_at ? new \DateTime($model->deleted_at) : null,
            role: $roles,
            model: $model,
        );
    }

    /**
     * Convierte Entity a array fillable para la base de datos
     */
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

    /**
     * Convierte Entity a Model Eloquent
     */
    public static function toModel(UsersEntity $entity): User
    {
        $model = new User();
        $model->fill(self::toFillableArray($entity));

        if ($entity->getId()) {
            $model->id = $entity->getId();
        }

        return $model;
    }
}
