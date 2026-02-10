<?php

namespace Modules\Users\Application\Services;

use Modules\Users\Domain\Contracts\Repositories\UsersRepository;

class UsersGetAllService
{
    public function __construct(private UsersRepository $repository) {}

    public function execute(): array
    {
        return $this->repository->all();
    }
}
