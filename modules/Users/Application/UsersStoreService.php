<?php

namespace Modules\Users\Application;

use Modules\Users\Domain\Contracts\Repositories\UsersRepository;

class UsersStoreService
{
    public function __construct(
        private UsersRepository $repository
    ) {}

    public function __invoke(
        string $name,
        bool $isActive = true
    ) {
        return $this->repository->store([
            'name' => $name,
            'is_active' => $isActive,
        ]);
    }
}