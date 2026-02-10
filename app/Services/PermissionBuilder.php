<?php

namespace App\Services;

use App\Enums\{ModuleType, PermissionType};

/**
 * Helper for building permission names
 * Follows pattern: {module}.{action}
 */
class PermissionBuilder
{
    /**
     * Build permission name
     *
     * @param ModuleType|string $module
     * @param PermissionType|null $action
     * @return string
     */
    public static function make(
        ModuleType|string $module,
        ?PermissionType $action = null
    ): string {
        $moduleName = $module instanceof ModuleType 
            ? strtolower($module->label()) 
            : $module;

        if ($action === null) {
            return $moduleName;
        }

        return "{$moduleName}.{$action->value}";
    }

    /**
     * Create multiple permissions for a module
     *
     * @param ModuleType $module
     * @param array<PermissionType> $actions
     * @return array<string>
     */
    public static function makeMany(
        ModuleType $module,
        array $actions
    ): array {
        return array_map(
            fn(PermissionType $action) => self::make($module, $action),
            $actions
        );
    }

    /**
     * Basic CRUD permissions
     *
     * @param ModuleType $module
     * @return array<string>
     */
    public static function crud(ModuleType $module): array
    {
        return self::makeMany($module, [
            PermissionType::VIEW,
            PermissionType::CREATE,
            PermissionType::EDIT,
            PermissionType::DELETE,
        ]);
    }

    /**
     * Full permissions including restore and force delete
     *
     * @param ModuleType $module
     * @return array<string>
     */
    public static function full(ModuleType $module): array
    {
        return self::makeMany($module, [
            PermissionType::VIEW,
            PermissionType::CREATE,
            PermissionType::EDIT,
            PermissionType::DELETE,
            PermissionType::RESTORE,
            PermissionType::FORCE_DELETE,
        ]);
    }
}
