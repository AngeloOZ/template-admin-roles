<?php

namespace Modules\Roles\Application\Services;

use Modules\Roles\Domain\Contracts\Repositories\RolesRepository;

class RolesGetService
{
    public function __construct(
        protected RolesRepository $repository
    ) {}

    /**
     * Get all roles excluding super_admin
     *
     * @return array
     */
    public function execute(): array
    {
        $data = $this->repository->getAllRoles();

        return array_map(function ($role) {
            return $role->toArray();
        }, $data);
    }

    public function executeWithPermissions(): array
    {
        $data = $this->repository->getRolesWithPermissions();

        return array_map(function ($role) {
            return $role->toArray();
        }, $data);
    }
}
