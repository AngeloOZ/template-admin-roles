<?php

namespace Modules\Roles\Application\Services;

use Modules\Roles\Domain\Contracts\Repositories\RolesRepository;
use Modules\Roles\Infrastructure\Eloquent\Models\Role;

class RolesDeleteService
{
    public function __construct(
        protected RolesRepository $repository
    ) {}

    /**
     * Eliminar un rol validando que no tenga usuarios asignados
     *
     * @param int $roleId
     * @return array
     * @throws \Exception
     */
    public function execute(int $roleId): array
    {
        $role = Role::findOrFail($roleId);

        // Validar que el rol no esté protegido
        if ($role->isProtected()) {
            throw new \Exception(
                "No se puede eliminar el rol '{$role->name}' porque está protegido del sistema."
            );
        }

        // Validar que no tenga usuarios asignados
        $usersCount = $role->users()->count();
        if ($usersCount > 0) {
            throw new \Exception(
                "No se puede eliminar el rol '{$role->name}' porque tiene {$usersCount} usuario(s) asignado(s)."
            );
        }

        // Ejecutar eliminación a través del repositorio
        $this->repository->delete($roleId);

        return [
            'success' => true,
            'message' => "El rol '{$role->name}' ha sido eliminado exitosamente.",
            'role_name' => $role->name,
        ];
    }
}
