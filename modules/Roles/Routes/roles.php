<?php

use Illuminate\Support\Facades\Route;
use Modules\Roles\Infrastructure\Http\Controllers\{
    RolesController,
    RolesCreateController,
    RolesStoreController,
    RolesUpdateController,
    RoleEditController,
    RolesDeleteController
};

Route::middleware(['web', 'auth'])
    ->prefix('roles')
    ->name('roles.')
    ->group(function () {
        Route::get('/', RolesController::class)
            ->middleware('permission:roles.index')
            ->name('index');

        Route::get('/create', RolesCreateController::class)
            ->middleware('permission:roles.create')
            ->name('create');
        
        Route::post('/', RolesStoreController::class)
            ->middleware('permission:roles.create')
            ->name('store');

        Route::get('/{id}/edit', RoleEditController::class)
            ->middleware('permission:roles.edit')
            ->name('edit');
        
        Route::put('/{id}', RolesUpdateController::class)
            ->middleware('permission:roles.edit')
            ->name('update');
        
        Route::delete('/{id}', RolesDeleteController::class)
            ->middleware('permission:roles.delete')
            ->name('destroy');
    });
