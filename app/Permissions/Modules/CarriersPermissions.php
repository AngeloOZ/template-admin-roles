<?php

namespace App\Permissions\Modules;

use App\Permissions\Contracts\PermissionModuleInterface;
use App\Models\Permission;
use App\Enums\ModuleType;

class CarriersPermissions implements PermissionModuleInterface
{
    public function __invoke(): void
    {
        $module = ModuleType::CARRIERS;
        $moduleId = $module->value;

        // Basic CRUD permissions
        Permission::firstOrCreate(
            ['name' => 'carriers.view'],
            [
                'guard_name' => 'web',
                'description' => 'View carriers',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'carriers.create'],
            [
                'guard_name' => 'web',
                'description' => 'Create carrier',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'carriers.edit'],
            [
                'guard_name' => 'web',
                'description' => 'Edit carrier',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'carriers.delete'],
            [
                'guard_name' => 'web',
                'description' => 'Delete carrier',
                'module_id' => $moduleId,
            ]
        );

        // Permissions for zones
        Permission::firstOrCreate(
            ['name' => 'carriers.zones.view'],
            [
                'guard_name' => 'web',
                'description' => 'View assigned zones',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'carriers.zones.assign'],
            [
                'guard_name' => 'web',
                'description' => 'Assign zones to carrier',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'carriers.export'],
            [
                'guard_name' => 'web',
                'description' => 'Export carriers',
                'module_id' => $moduleId,
            ]
        );
    }
}
