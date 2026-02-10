<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Infrastructure\Http\Controllers\LoginController;
use Modules\Auth\Infrastructure\Http\Controllers\LogoutController;

Route::middleware(['web', 'guest'])
    ->prefix('/')
    ->name('auth.')
    ->group(function () {
        Route::post('login', LoginController::class)->name('login');
    });

Route::middleware(['web', 'auth'])
    ->prefix('/')
    ->name('auth.')
    ->group(function () {
        Route::post('logout', LogoutController::class)->name('logout');
    });
