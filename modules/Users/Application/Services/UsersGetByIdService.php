<?php

namespace Modules\Users\Application\Services;

use Modules\Users\Domain\Contracts\Repositories\UsersRepository;

class UsersGetByIdService
{
    public function __construct(private UsersRepository $repository) {}

    public function execute(int $userId): array
    {
        return $this->repository->getById($userId)->toArray();
    }
}
