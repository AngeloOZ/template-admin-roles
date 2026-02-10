<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Roles\Infrastructure\Eloquent\Models\Module;
use Modules\Roles\Infrastructure\Eloquent\Models\Permission;

class PermissionsSeeder extends Seeder
{
    /**
     * Acciones estándar CRUD para la mayoría de submódulos
     * Cada submódulo puede personalizar sus propias acciones
     */
    private array $standardActions = [
        ['name' => 'index', 'description' => 'Ver listado'],
        ['name' => 'create', 'description' => 'Crear'],
        ['name' => 'edit', 'description' => 'Editar'],
        ['name' => 'delete', 'description' => 'Eliminar'],
    ];
    /**
     * Seed de permisos del sistema
     */
    public function run(): void
    {
        $this->command->info('🔐 Creando permisos...');

        $this->createAutenticacionPermissions();

        $total = Permission::count();
        $this->command->info("✅ Total: {$total} permisos creados");
    }


    /**
     * SECCIÓN: Autenticación
     */
    private function createAutenticacionPermissions(): void
    {
        $module = Module::where('slug', 'autenticacion')->first();

        $modulePermission = Permission::updateOrCreate(
            ['name' => 'authentication.module'],
            [
                'guard_name' => 'web',
                'type' => 'modulo',
                'description' => 'Sección Autenticación',
                'module_id' => $module->id,
                'permission_id' => null,
                'attributes' => null,
            ]
        );

        // SUBMÓDULO: Roles
        $this->createSubmoduleWithActions(
            $module,
            $modulePermission,
            'roles',
            'Roles',
            'shield',
            'roles.index'
        );

        // SUBMÓDULO: Usuarios
        $this->createSubmoduleWithActions(
            $module,
            $modulePermission,
            'users',
            'Usuarios',
            'user',
            'users.index'
        );

        $this->command->line('  ✓ Autenticación (2 submódulos)');
    }

    /**
     * Helper: Crear submódulo con sus acciones
     * 
     * @param array|null $actions Array de acciones custom. Si es null, usa las estándar CRUD.
     * @note Las acciones son CUSTOM por submódulo.
     */
    private function createSubmoduleWithActions(
        $module,
        $modulePermission,
        string $slug,
        string $name,
        string $icon,
        ?string $href = null,
        ?array $actions = null
    ): void {
        // Crear SUBMÓDULO (aparece en sidebar)
        $submodule = Permission::updateOrCreate(
            ['name' => "{$slug}.submodule"],
            [
                'guard_name' => 'web',
                'type' => 'submodulo',
                'description' => $name,
                'module_id' => $module->id,
                'permission_id' => $modulePermission->id,
                'attributes' => json_encode([
                    'href' => $href,
                    'icon' => $icon,
                ]),
            ]
        );

        // Crear ACCIONES (NO aparecen en sidebar, solo para validación)
        // Si no se especifican acciones, usar las estándar
        $actions = $actions ?? $this->standardActions;

        foreach ($actions as $action) {
            Permission::updateOrCreate(
                ['name' => "{$slug}.{$action['name']}"],
                [
                    'guard_name' => 'web',
                    'type' => 'accion',
                    'description' => $action['description'],
                    'module_id' => $module->id,
                    'permission_id' => $submodule->id,
                    'attributes' => json_encode(['selectable' => true]),
                ]
            );
        }
    }
}
