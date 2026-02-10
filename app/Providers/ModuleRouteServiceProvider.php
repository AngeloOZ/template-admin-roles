<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;

class ModuleRouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadModuleRoutes();
    }

    /**
     * Carga automáticamente las rutas de todos los módulos
     */
    protected function loadModuleRoutes(): void
    {
        $modulesPath = base_path('modules');
        
        if (!File::exists($modulesPath)) {
            return;
        }

        $modules = File::directories($modulesPath);
        
        foreach ($modules as $modulePath) {
            $moduleName = basename($modulePath);
            
            // Saltar el módulo Shared (no tiene rutas)
            if ($moduleName === 'Shared') {
                continue;
            }
            
            // Rutas web
            $webRoutePath = "{$modulePath}/Routes/" . strtolower($moduleName) . ".php";
            if (File::exists($webRoutePath)) {
                Route::middleware('web')
                    ->group($webRoutePath);
            }
            
            // Rutas API
            $apiRoutePath = "{$modulePath}/Routes/Api/" . strtolower($moduleName) . ".php";
            if (File::exists($apiRoutePath)) {
                Route::middleware('api')
                    ->prefix('api')
                    ->group($apiRoutePath);
            }
        }
    }
}
