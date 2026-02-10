<?php

namespace Modules\Roles\Infrastructure\Eloquent\Repositories;

use Modules\Roles\Infrastructure\Eloquent\Models\Role;
use Modules\Roles\Infrastructure\Eloquent\Mappers\RolesMapper;
use Modules\Roles\Domain\Contracts\Repositories\RolesRepository;
use Modules\Shared\Infrastructure\Eloquent\Repositories\EloquentRepositoryAbstract;
use App\Constants\RoleNames;

class EloquentRolesRepository extends EloquentRepositoryAbstract implements RolesRepository
{
    public function entity()
    {
        return Role::class;
    }

    public function mapper()
    {
        return RolesMapper::class;
    }

    /**
     * Get all roles with permissions excluding super_admin
     *
     * @return array
     */
    public function getRolesWithPermissions(): array
    {
        $roles = $this->entity
            ->with('permissions', 'permissions.module')
            ->where('name', '!=', RoleNames::SUPER_ADMINISTRATOR)
            ->orderBy('name')
            ->get();

        return $this->mapper->toEntities($roles);
    }

    /**
     * Crear un rol nuevo con permisos
     */
    public function create($data)
    {
        $permissions = $data['permissions'] ?? [];

        // Remover permisos del array antes de crear el rol
        unset($data['permissions']);

        $model = $this->entity->create($data);

        // Sincronizar permisos si existen
        if (!empty($permissions)) {
            $model->syncPermissions($permissions);
        }

        // Recargar para obtener relaciones actualizadas
        $model->load('permissions');

        return $this->mapper->toEntity($model);
    }

    /**
     * Actualizar un rol existente con sus permisos
     */
    public function update(int $roleId, $data)
    {
        $permissions = $data['permissions'] ?? [];

        // Remover permisos del array antes de actualizar el rol
        unset($data['permissions']);

        $model = $this->entity->findOrFail($roleId);
        $model->update($data);

        // Sincronizar permisos si existen
        if (!empty($permissions)) {
            $model->syncPermissions($permissions);
        }

        // Recargar para obtener relaciones actualizadas
        $model->load('permissions');

        return $this->mapper->toEntity($model);
    }

    /**
     * Get all roles excluding super_admin
     *
     * @return array
     */
    public function getAllRoles(): array
    {
        $roles = $this->entity
            ->where('name', '!=', RoleNames::SUPER_ADMINISTRATOR)
            ->orderBy('name')
            ->get();

        return $this->mapper->toEntities($roles);
    }

    /**
     * Get a role by ID with its permissions
     *
     * @param int $id
     * @return mixed
     */
    public function findByIdWithPermissions(int $id)
    {
        $model = $this->entity
            ->with('permissions', 'permissions.module')
            ->findOrFail($id);

        return $this->mapper->toEntity($model);
    }

    /**
     * Eliminar un rol por ID (hard delete, sin soft delete)
     *
     * @param int $roleId
     * @return bool
     */
    public function delete(int $roleId): bool
    {
        $model = $this->entity->findOrFail($roleId);

        // Eliminar los permisos asociados
        $model->permissions()->detach();

        // Eliminar el rol (hard delete)
        return $model->forceDelete();
    }

    /**
     * Get a role by name or ID with its permissions
     *
     * @param string|int $nameOrId Role name or ID
     * @return mixed
     */
    public function findByNameOrIdWithPermissions($nameOrId)
    {
        if (is_numeric($nameOrId)) {
            // Search by ID
            $model = $this->entity
                ->with('permissions')
                ->findOrFail($nameOrId);
        } else {
            // Search by name
            $model = $this->entity
                ->with('permissions')
                ->where('name', $nameOrId)
                ->firstOrFail();
        }

        return $this->mapper->toEntity($model);
    }
}
