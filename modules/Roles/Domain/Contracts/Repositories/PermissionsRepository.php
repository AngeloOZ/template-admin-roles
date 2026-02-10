<?php

namespace Modules\Roles\Domain\Contracts\Repositories;

use Modules\Shared\Domain\Contracts\Repositories\RepositoryInterface;
use Modules\Shared\Infrastructure\Eloquent\Criteria\CriteriaInterface;

interface PermissionsRepository extends RepositoryInterface, CriteriaInterface
{
    public function store(array $data);
    
    public function update(int $id, array $data);

    public function getAllWithModules(?bool $status = null): array;
}