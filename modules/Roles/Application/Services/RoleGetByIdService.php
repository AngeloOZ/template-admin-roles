<?php

namespace Modules\Roles\Application\Services;

use Modules\Roles\Domain\Contracts\Repositories\RolesRepository;

class RoleGetByIdService
{
    public function __construct(
        protected RolesRepository $repository
    ) {}

    /**
     * Get a role by ID with its permissions
     *
     * @param int $id
     * @return array
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function execute(int $id): array
    {
        $role = $this->repository->findByIdWithPermissions($id);

        return $role->toArray();
    }
}
