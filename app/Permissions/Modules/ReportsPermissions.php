<?php

namespace App\Permissions\Modules;

use App\Permissions\Contracts\PermissionModuleInterface;
use App\Models\Permission;
use App\Enums\ModuleType;

class ReportsPermissions implements PermissionModuleInterface
{
    public function __invoke(): void
    {
        $module = ModuleType::REPORTS;
        $moduleId = $module->value;

        Permission::firstOrCreate(
            ['name' => 'reports.view'],
            [
                'guard_name' => 'web',
                'description' => 'View reports',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'reports.shipments'],
            [
                'guard_name' => 'web',
                'description' => 'Generate shipments report',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'reports.carriers'],
            [
                'guard_name' => 'web',
                'description' => 'Generate carriers report',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'reports.clients'],
            [
                'guard_name' => 'web',
                'description' => 'Generate clients report',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'reports.export'],
            [
                'guard_name' => 'web',
                'description' => 'Export reports',
                'module_id' => $moduleId,
            ]
        );
    }
}
