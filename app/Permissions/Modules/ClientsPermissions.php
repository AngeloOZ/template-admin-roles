<?php

namespace App\Permissions\Modules;

use App\Permissions\Contracts\PermissionModuleInterface;
use App\Models\Permission;
use App\Enums\ModuleType;

class ClientsPermissions implements PermissionModuleInterface
{
    public function __invoke(): void
    {
        $module = ModuleType::CLIENTS;
        $moduleId = $module->value;

        // Basic CRUD permissions for clients
        Permission::firstOrCreate(
            ['name' => 'clients.view'],
            [
                'guard_name' => 'web',
                'description' => 'View clients',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'clients.create'],
            [
                'guard_name' => 'web',
                'description' => 'Create client',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'clients.edit'],
            [
                'guard_name' => 'web',
                'description' => 'Edit client',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'clients.delete'],
            [
                'guard_name' => 'web',
                'description' => 'Delete client',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'clients.restore'],
            [
                'guard_name' => 'web',
                'description' => 'Restore deleted client',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'clients.export'],
            [
                'guard_name' => 'web',
                'description' => 'Export clients',
                'module_id' => $moduleId,
            ]
        );

        // Permissions for origin locations
        Permission::firstOrCreate(
            ['name' => 'clients.locations.view'],
            [
                'guard_name' => 'web',
                'description' => 'View origin locations',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'clients.locations.create'],
            [
                'guard_name' => 'web',
                'description' => 'Create origin location',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'clients.locations.edit'],
            [
                'guard_name' => 'web',
                'description' => 'Edit origin location',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'clients.locations.delete'],
            [
                'guard_name' => 'web',
                'description' => 'Delete origin location',
                'module_id' => $moduleId,
            ]
        );
    }
}
