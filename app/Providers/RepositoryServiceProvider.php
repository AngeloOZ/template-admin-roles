<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\File;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->registerModuleRepositories();
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Registra automáticamente los repositorios de todos los módulos
     * siguiendo la convención:
     * - Interface: Modules\{Modulo}\Domain\Contracts\Repositories\{Nombre}Repository
     * - Implementación: Modules\{Modulo}\Infrastructure\Eloquent\Repositories\Eloquent{Nombre}Repository
     */
    protected function registerModuleRepositories(): void
    {
        $modulesPath = base_path('modules');
        
        // Verificar que exista la carpeta modules
        if (!File::exists($modulesPath)) {
            return;
        }

        // Obtener todos los módulos
        $modules = File::directories($modulesPath);
        
        foreach ($modules as $modulePath) {
            $moduleName = basename($modulePath);
            
            // Saltar el módulo Shared (no tiene repositorios propios de dominio)
            if ($moduleName === 'Shared') {
                continue;
            }
            
            $contractsPath = "{$modulePath}/Domain/Contracts/Repositories";
            
            // Verificar que exista la carpeta de contratos
            if (!File::exists($contractsPath)) {
                continue;
            }
            
            // Obtener todos los archivos de contratos
            $contracts = File::files($contractsPath);
            
            foreach ($contracts as $contract) {
                $contractName = $contract->getFilenameWithoutExtension();
                
                // Construir nombres completos de las clases
                $contractClass = "Modules\\{$moduleName}\\Domain\\Contracts\\Repositories\\{$contractName}";
                $implementationClass = "Modules\\{$moduleName}\\Infrastructure\\Eloquent\\Repositories\\Eloquent{$contractName}";
                
                // Verificar que la implementación existe antes de registrar
                if (class_exists($implementationClass)) {
                    $this->app->bind($contractClass, $implementationClass);
                }
            }
        }
    }
}
