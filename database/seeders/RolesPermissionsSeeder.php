<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class RolesPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Este es el seeder principal que orquesta todos los demás
     * Ejecutar con: php artisan db:seed --class=RolesPermissionsSeeder
     */
    public function run(): void
    {
        $this->command->info('🚀 Iniciando seed del sistema de Roles y Permisos...');
        $this->command->newLine();

        $this->clearCache();

        // Ejecutar seeders en orden específico
        $this->command->info('📋 Ejecutando seeders en orden...');
        
        // 1. Módulos primero (base del sistema)
        $this->call(ModulesSeeder::class);
        
        // 2. Permisos (dependen de módulos)
        $this->call(PermissionsSeeder::class);
        
        // 3. Roles (dependen de permisos)
        $this->call(RolesSeeder::class);
        
        // 4. Usuario Super Admin (depende de roles)
        $this->call(UsersSeeder::class);

        $this->command->newLine();
        $this->command->info('✅ Seed completado exitosamente');
        $this->command->newLine();
        $this->command->info('📧 Email: admin@services.com');
        $this->command->info('🔑 Password: Services2025!');
    }

    /**
     * Limpiar cache del sistema
     */
    private function clearCache(): void
    {
        $this->command->info('🧹 Limpiando cache...');
        
        // Cache de permisos de Spatie
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        
        // Cache del menú de navegación
        Cache::forget('navigations');
        
        $this->command->line('  ✓ Cache limpiado');
    }
}
