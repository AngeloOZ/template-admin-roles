<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Roles\Infrastructure\Eloquent\Models\Permission;
use Modules\Roles\Infrastructure\Eloquent\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Seed de roles del sistema
     */
    public function run(): void
    {
        $this->command->info('👥 Creando roles...');

        // Crear roles
        $this->createSuperAdministrator();
        $this->createAdministrator();

        $this->command->info('✅ 2 roles creados');
    }

    /**
     * Rol: Super Administrator
     */
    private function createSuperAdministrator(): void
    {
        $role = Role::updateOrCreate(
            ['name' => 'super-administrator'],
            [
                'guard_name' => 'web',
                'display_name' => 'Super Administrator',
                'description' => 'Usuario con acceso total y control absoluto del sistema. Puede gestionar todos los módulos, configuraciones, roles, permisos y usuarios sin restricciones.',
                'type' => 'system',
            ]
        );

        // Asignar TODOS los permisos
        $role->syncPermissions(Permission::all());

        $count = $role->permissions()->count();
        $this->command->line("  ✓ super-administrator ({$count} permisos)");
    }

    /**
     * Rol: Administrator
     */
    private function createAdministrator(): void
    {
        $role = Role::updateOrCreate(
            ['name' => 'administrator'],
            [
                'guard_name' => 'web',
                'display_name' => 'Administrator',
                'description' => 'Administrador del sistema con acceso completo a todas las operaciones. Puede gestionar muy parecido a super administrador',
                'type' => 'system',
            ]
        );

        // Admin tiene acceso completo a todas las secciones y submódulos
        // (Operaciones, Logística, Paquetes, Autenticación)
        $role->syncPermissions(Permission::all());

        $count = $role->permissions()->count();
        $this->command->line("  ✓ administrator ({$count} permisos)");
    }
}
