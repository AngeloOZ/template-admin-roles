<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Infrastructure\Http\Controllers\RegisterController;

Route::middleware(['web', 'guest'])
    ->prefix('/')
    ->name('auth.')
    ->group(function () {
        Route::post('register', RegisterController::class)->name('register');
    });
