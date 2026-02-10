<?php

namespace Modules\Users\Application\Services;

use Modules\Users\Domain\Contracts\Repositories\UsersRepository;
use Modules\Users\Infrastructure\Eloquent\Models\User;

class UsersDeleteService
{
    public function __construct(
        private UsersRepository $repository,
        private User $userModel
    ) {}

    /**
     * Eliminar (soft delete) un usuario
     *
     * @param int $userId
     * @return array
     * @throws \Exception
     */
    public function execute(int $userId): array
    {
        // Obtener usuario a través del repositorio
        $userEntity = $this->repository->getById($userId);
        
        if (!$userEntity) {
            throw new \Exception('Usuario no encontrado');
        }

        // Validar que no sea Super Admin usando el modelo inyectado
        if ($this->isSuperAdmin($userId)) {
            throw new \Exception(
                "No se puede eliminar al usuario '{$userEntity->getFirstName()} {$userEntity->getLastName()}' porque es un Super Administrador del sistema."
            );
        }

        // Ejecutar soft delete a través del repositorio
        $this->repository->delete($userId);

        return [
            'success' => true,
            'message' => "El usuario '{$userEntity->getFirstName()} {$userEntity->getLastName()}' ha sido eliminado exitosamente.",
            'user_name' => "{$userEntity->getFirstName()} {$userEntity->getLastName()}",
        ];
    }

    /**
     * Verificar si un usuario es Super Admin
     */
    private function isSuperAdmin(int $userId): bool
    {
        return $this->userModel->find($userId)?->isSuperAdmin() ?? false;
    }
}

