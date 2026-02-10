<?php

namespace App\Constants;

/**
 * Nombres de roles del sistema
 * Centraliza los nombres de roles para evitar hardcoding
 * FORMATO: slug (minúsculas, guiones medios, sin espacios)
 */
class RoleNames
{
    /**
     * Super Administrator - Rol con acceso total al sistema
     */
    public const SUPER_ADMINISTRATOR = 'super-administrator';

    /**
     * Administrator - Rol administrativo
     */
    public const ADMINISTRATOR = 'administrator';

    /**
     * Transportista - Rol para usuarios transportistas
     */
    public const TRANSPORTISTA = 'transportista';
}
