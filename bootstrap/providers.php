<?php

return [
    App\Providers\AppServiceProvider::class,
    // App\Providers\FortifyServiceProvider::class, // Deshabilitado - usando autenticación custom
    App\Providers\RepositoryServiceProvider::class,
    App\Providers\ModuleRouteServiceProvider::class,
];
