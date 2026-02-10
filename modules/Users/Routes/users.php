<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Infrastructure\Http\Controllers\UsersController;
use Modules\Users\Infrastructure\Http\Controllers\UsersCreateController;
use Modules\Users\Infrastructure\Http\Controllers\UsersStoreController;
use Modules\Users\Infrastructure\Http\Controllers\UsersEditController;
use Modules\Users\Infrastructure\Http\Controllers\UsersUpdateController;
use Modules\Users\Infrastructure\Http\Controllers\UsersDeleteController;
use Modules\Users\Infrastructure\Http\Controllers\UsersToggleStatusController;

/**
 * Rutas web del módulo Users - CRUD Admin
 */

Route::middleware(['web', 'auth'])
    ->prefix('usuarios')
    ->name('users.')
    ->group(function () {
        Route::get('/', UsersController::class)
            ->middleware('permission:users.index')
            ->name('index');
        
        Route::get('crear', UsersCreateController::class)
            ->middleware('permission:users.create')
            ->name('create');
        
        Route::post('/', UsersStoreController::class)
            ->middleware('permission:users.create')
            ->name('store');

        Route::get('{id}/editar', UsersEditController::class)
            ->middleware('permission:users.edit')
            ->name('edit');

        Route::put('{id}', UsersUpdateController::class)
            ->middleware('permission:users.edit')
            ->name('update');
        
        Route::delete('{id}', UsersDeleteController::class)
            ->middleware('permission:users.delete')
            ->name('delete');
    });

/**
 * Rutas API del módulo Users
 */
Route::middleware(['api', 'auth:sanctum'])
    ->prefix('api/usuarios')
    ->name('api.users.')
    ->group(function () {
        Route::patch('{id}/toggle-status', UsersToggleStatusController::class)->name('toggle-status');
    });
