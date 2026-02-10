<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Roles\Infrastructure\Eloquent\Models\Module;

class ModulesSeeder extends Seeder
{
    /**
     * Seed de módulos del sistema
     */
    public function run(): void
    {
        $this->command->info('📦 Creando módulos...');

        $modules = $this->getModules();

        foreach ($modules as $moduleData) {
            Module::updateOrCreate(
                ['slug' => $moduleData['slug']],
                $moduleData
            );
            $this->command->line("  ✓ {$moduleData['name']}");
        }

        $count = count($modules);
        $this->command->info("✅ {$count} módulos creados");
    }

    /**
     * Definición de módulos del sistema
     * Los módulos son SECCIONES que agrupan submódulos
     */
    private function getModules(): array
    {
        return [
            [
                'name' => 'Autenticación',
                'slug' => 'autenticacion',
                'description' => 'Gestión de roles y usuarios',
                'icon' => 'shield',
                'order' => 4,
                'status' => true,
            ],
        ];
    }
}
