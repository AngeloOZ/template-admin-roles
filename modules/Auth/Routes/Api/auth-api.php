<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Infrastructure\Http\Controllers\Api\{
    LoginApiController,
    LogoutApiController,
    UserApiController
};

Route::prefix('auth')
    ->name('api.auth.')
    ->group(function () {
        // Sin autenticación
        Route::post('login', LoginApiController::class)->name('login');

        // Con autenticación (Sanctum) - validación completa + respuesta JSON
        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', LogoutApiController::class)->name('logout');
            Route::get('user', UserApiController::class)->name('user');
        });
    });
