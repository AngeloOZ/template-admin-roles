<?php

use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\CheckAdminPermission;
use App\Http\Middleware\ConvertToCamelCase;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',

        // Carga dinámica de rutas de módulos
        then: function () {
            $modulesPath = base_path('modules');

            // Verificar que exista la carpeta modules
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

                // Cargar rutas web del módulo (archivo principal)
                $webRoutePath = "{$modulePath}/Routes/" . strtolower($moduleName) . ".php";
                if (File::exists($webRoutePath)) {
                    Route::middleware('web')->group($webRoutePath);
                }

                // Cargar rutas web por secciones (Routes/Web/*.php)
                $webRoutesPath = "{$modulePath}/Routes/Web";
                if (File::exists($webRoutesPath)) {
                    $webRoutes = File::files($webRoutesPath);
                    foreach ($webRoutes as $webRoute) {
                        Route::middleware('web')->group($webRoute->getPathname());
                    }
                }

                // Cargar rutas API del módulo (archivo principal)
                $apiRoutePath = "{$modulePath}/Routes/Api/" . strtolower($moduleName) . ".php";
                if (File::exists($apiRoutePath)) {
                    Route::middleware('api')->prefix('api')->group($apiRoutePath);
                }

                // Cargar rutas API por secciones (Routes/Api/*.php)
                $apiRoutesPath = "{$modulePath}/Routes/Api";
                if (File::exists($apiRoutesPath)) {
                    $apiRoutes = File::files($apiRoutesPath);
                    foreach ($apiRoutes as $apiRoute) {
                        Route::middleware('api')->prefix('api')->group($apiRoute->getPathname());
                    }
                }
            }
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state']);

        $middleware->web(append: [
            // HandleAppearance::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        // Middleware para API
        $middleware->api(append: [
            ConvertToCamelCase::class,
        ]);

        // Registrar middlewares de Spatie Permission y personalizados
        $middleware->alias([
            'checkAdminPermission' => CheckAdminPermission::class,
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'handle.sanctum.auth.fail' => \App\Http\Middleware\HandleSanctumAuthFail::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Auth\AuthenticationException $e, $request) {
            // Devolver JSON para solicitudes API
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token no válido o no proporcionado',
                ], 401);
            }

            // Para solicitudes web, redirigir al login
            return redirect()->guest(route('login'));
        });

        $exceptions->render(function (HttpException $e, $request) {
            $statusCode = $e->getStatusCode();
            if ($statusCode === 404) {
                return Inertia::render('errors/not-found', [
                    'message' => $e->getMessage() ?: 'Parece que la página que estás buscando no está disponible o no existe.'
                ])
                    ->toResponse($request)
                    ->setStatusCode(404);
            }

            if ($statusCode === 403) {
                return Inertia::render('errors/forbidden', [
                    'message' => $e->getMessage() ?: 'No tienes permisos suficientes para acceder a esta sección.'
                ])
                    ->toResponse($request)
                    ->setStatusCode(403);
            }

            if ($statusCode === 405) {
                return Inertia::render('errors/method-not-allowed', [
                    'message' => $e->getMessage() ?: 'El método de solicitud no está permitido para esta ruta.'
                ])
                    ->toResponse($request)
                    ->setStatusCode(405);
            }
        });
    })->create();
