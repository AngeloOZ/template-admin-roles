<?php

namespace Modules\Roles\Application\Services;

use Modules\Roles\Domain\Contracts\Repositories\RolesRepository;

class RoleGetByNameOrIdService
{
    public function __construct(
        protected RolesRepository $repository
    ) {}

    /**
     * Get a role by name or ID with its permissions
     *
     * @param string|int $nameOrId Role name or ID
     * @return array
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function execute($nameOrId): array
    {
        $role = $this->repository->findByNameOrIdWithPermissions($nameOrId);

        return $role->toArray();
    }
}
