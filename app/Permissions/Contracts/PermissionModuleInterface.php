<?php

namespace App\Permissions\Contracts;

/**
 * Interface para clases de permisos invocables
 */
interface PermissionModuleInterface
{
    /**
     * Crear los permisos del módulo
     *
     * @return void
     */
    public function __invoke(): void;
}
