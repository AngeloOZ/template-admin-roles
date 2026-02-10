<?php

namespace Modules\Users\Domain\Contracts\Repositories;

use Modules\Users\Domain\Entities\UsersEntity;

interface UsersRepository
{
    public function all(array $relations = ['roles']): array;

    public function getById(int $id): UsersEntity;

    public function create(array $data): UsersEntity;

    public function update(int $id, array $data) : UsersEntity;

    public function delete(int $id): bool;

    public function findByEmail(string $email): ?UsersEntity;
}
