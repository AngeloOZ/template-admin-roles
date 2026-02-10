<?php

namespace App\Permissions\Modules;

use App\Permissions\Contracts\PermissionModuleInterface;
use App\Models\Permission;
use App\Enums\ModuleType;

class ShipmentsPermissions implements PermissionModuleInterface
{
    public function __invoke(): void
    {
        $module = ModuleType::SHIPMENTS;
        $moduleId = $module->value;

        // Basic CRUD permissions for shipments
        Permission::firstOrCreate(
            ['name' => 'shipments.view'],
            [
                'guard_name' => 'web',
                'description' => 'View shipments',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'shipments.create'],
            [
                'guard_name' => 'web',
                'description' => 'Create shipment',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'shipments.edit'],
            [
                'guard_name' => 'web',
                'description' => 'Edit shipment',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'shipments.delete'],
            [
                'guard_name' => 'web',
                'description' => 'Delete shipment',
                'module_id' => $moduleId,
            ]
        );

        // Special permissions for shipments
        Permission::firstOrCreate(
            ['name' => 'shipments.assign'],
            [
                'guard_name' => 'web',
                'description' => 'Assign carrier to shipment',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'shipments.track'],
            [
                'guard_name' => 'web',
                'description' => 'Track shipment',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'shipments.export'],
            [
                'guard_name' => 'web',
                'description' => 'Export shipments',
                'module_id' => $moduleId,
            ]
        );

        // Permissions for package management
        Permission::firstOrCreate(
            ['name' => 'shipments.packages.view'],
            [
                'guard_name' => 'web',
                'description' => 'View shipment packages',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'shipments.packages.edit'],
            [
                'guard_name' => 'web',
                'description' => 'Edit package information',
                'module_id' => $moduleId,
            ]
        );

        // Permissions for history
        Permission::firstOrCreate(
            ['name' => 'shipments.history.view'],
            [
                'guard_name' => 'web',
                'description' => 'View status history',
                'module_id' => $moduleId,
            ]
        );
    }
}
