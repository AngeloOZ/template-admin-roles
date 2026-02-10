<?php

namespace App\Permissions\Modules;

use App\Permissions\Contracts\PermissionModuleInterface;
use App\Models\Permission;
use App\Enums\ModuleType;

class UsersPermissions implements PermissionModuleInterface
{
    public function __invoke(): void
    {
        $module = ModuleType::USERS;
        $moduleId = $module->value;

        // Permissions for users
        Permission::firstOrCreate(
            ['name' => 'users.view'],
            [
                'guard_name' => 'web',
                'description' => 'View users',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'users.create'],
            [
                'guard_name' => 'web',
                'description' => 'Create user',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'users.edit'],
            [
                'guard_name' => 'web',
                'description' => 'Edit user',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'users.delete'],
            [
                'guard_name' => 'web',
                'description' => 'Delete user',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'users.restore'],
            [
                'guard_name' => 'web',
                'description' => 'Restore deleted user',
                'module_id' => $moduleId,
            ]
        );

        // Permissions for roles
        Permission::firstOrCreate(
            ['name' => 'users.roles.view'],
            [
                'guard_name' => 'web',
                'description' => 'View roles',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'users.roles.create'],
            [
                'guard_name' => 'web',
                'description' => 'Create role',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'users.roles.edit'],
            [
                'guard_name' => 'web',
                'description' => 'Edit role',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'users.roles.delete'],
            [
                'guard_name' => 'web',
                'description' => 'Delete role',
                'module_id' => $moduleId,
            ]
        );

        // Permissions for role assignment
        Permission::firstOrCreate(
            ['name' => 'users.roles.assign'],
            [
                'guard_name' => 'web',
                'description' => 'Assign roles to users',
                'module_id' => $moduleId,
            ]
        );

        // Permissions for permission management
        Permission::firstOrCreate(
            ['name' => 'users.permissions.view'],
            [
                'guard_name' => 'web',
                'description' => 'View system permissions',
                'module_id' => $moduleId,
            ]
        );

        Permission::firstOrCreate(
            ['name' => 'users.permissions.assign'],
            [
                'guard_name' => 'web',
                'description' => 'Assign permissions to roles',
                'module_id' => $moduleId,
            ]
        );
    }
}
