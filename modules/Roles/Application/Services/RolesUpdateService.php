<?php

namespace Modules\Roles\Application\Services;

use Modules\Roles\Domain\Contracts\Repositories\RolesRepository;

class RolesUpdateService
{
    public function __construct(private RolesRepository $repository)
    {
    }

    /**
     * Actualizar rol con todos sus datos incluyendo permisos
     */
    public function execute(int $roleId, array $data): array
    {
        // Generar slug automáticamente del displayName si existe
        if (isset($data['displayName'])) {
            $data['name'] = $this->generateSlug($data['displayName']);
            $data['display_name'] = $data['displayName'];
        }
        
        $role = $this->repository->update($roleId, $data);
        
        return $role->toArray();
    }

    /**
     * Generar slug a partir del displayName
     * Ejemplo: "Super Administrator" -> "super-administrator"
     */
    private function generateSlug(string $displayName): string
    {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $displayName), '-'));
    }
}
