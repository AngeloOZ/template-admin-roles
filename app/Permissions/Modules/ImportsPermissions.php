<?php

namespace App\Permissions\Modules;

use App\Permissions\Contracts\PermissionModuleInterface;
use App\Models\Permission;
use App\Enums\ModuleType;

class ImportsPermissions implements PermissionModuleInterface
{
    public function __invoke(): void
    {
        $module = ModuleType::IMPORTS;
        $moduleId = $module->value;

        Permission::firstOrCreate(
            ['name' => 'imports.view'],
            [
                'guard_name' => 'web',
                'description' => 'View import history',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'imports.create'],
            [
                'guard_name' => 'web',
                'description' => 'Import data',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'imports.delete'],
            [
                'guard_name' => 'web',
                'description' => 'Delete import record',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'imports.download-template'],
            [
                'guard_name' => 'web',
                'description' => 'Download import templates',
                'module_id' => $moduleId,
            ]
        );
    }
}
