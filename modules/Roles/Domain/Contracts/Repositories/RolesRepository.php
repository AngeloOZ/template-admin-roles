<?php

namespace Modules\Roles\Domain\Contracts\Repositories;

use Modules\Shared\Domain\Contracts\Repositories\RepositoryInterface;
use Modules\Shared\Infrastructure\Eloquent\Criteria\CriteriaInterface;

interface RolesRepository extends RepositoryInterface, CriteriaInterface
{
    /**
     * Get all roles excluding super_admin
     *
     * @return array
     */
    public function getAllRoles(): array;

    public function getRolesWithPermissions(): array;

    /**
     * Get a role by ID with its permissions
     *
     * @param int $id
     * @return mixed
     */
    public function findByIdWithPermissions(int $id);

    /**
     * Get a role by name or ID with its permissions
     *
     * @param string|int $nameOrId
     * @return mixed
     */
    public function findByNameOrIdWithPermissions($nameOrId);

    /**
     * Guardar un rol desde una Entity
     */
    public function create($entity);
    public function update(int $roleId, array $data);

    /**
     * Eliminar un rol por ID
     *
     * @param int $roleId
     * @return bool
     */
    public function delete(int $roleId): bool;
}
