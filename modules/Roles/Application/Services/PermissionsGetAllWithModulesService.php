<?php

namespace Modules\Roles\Application\Services;

use Modules\Roles\Domain\Contracts\Repositories\PermissionsRepository;

class PermissionsGetAllWithModulesService
{
    public function __construct(
        private PermissionsRepository $repository
    ) {}

    public function execute(): array
    {
        return $this->repository->getAllWithModules();
    }
}
