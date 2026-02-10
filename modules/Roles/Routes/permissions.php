<?php

use Illuminate\Support\Facades\Route;

/**
 * Rutas web del módulo Permissions
 */

Route::middleware(['web'])
    ->prefix('permissions')
    ->name('permissions.')
    ->group(function () {
        Route::get('/', function () {
            return response()->json([
                'module' => 'Permissions',
                'status' => 'active',
            ]);
        })->name('index');
    });