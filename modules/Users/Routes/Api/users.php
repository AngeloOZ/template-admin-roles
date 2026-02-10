<?php

use Illuminate\Support\Facades\Route;

/**
 * Rutas API del módulo Users - CRUD
 */
Route::prefix('users')
    ->middleware('auth:sanctum')
    ->name('api.users.')
    ->group(function () {
        Route::get('/', function () {
            return response()->json([
                'success' => true,
                'module' => 'Users',
                'data' => [],
            ]);
        })->name('list');
    });

