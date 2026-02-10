<?php

namespace Modules\Roles\Domain\Contracts\Repositories;

use Modules\Shared\Domain\Contracts\Repositories\RepositoryInterface;

interface ModuleRepository extends RepositoryInterface
{
    /**
     * Obtener todos los módulos con permisos para la navegación
     * 
     * @return \Illuminate\Support\Collection
     */
    public function allModulesForNavigation();
}
