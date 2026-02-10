<?php

namespace Modules\Users\Application\Services;

use Modules\Users\Domain\Contracts\Repositories\UsersRepository;

class UsersToggleStatusService
{
    public function __construct(
        private UsersRepository $usersRepository,
    ) {}

    /**
     * Alternar el estado del usuario (activar/desactivar)
     */
    public function execute(int $userId)
    {
        $userEntity = $this->usersRepository->getById($userId);
        $newStatus = $userEntity->getStatus() === 'active' ? 'inactive' : 'active';
        $updatedEntity = $this->usersRepository->update($userId, ['status' => $newStatus]);
        return $updatedEntity->toArray();
    }
}
