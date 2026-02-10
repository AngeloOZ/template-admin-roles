<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use Modules\Auth\Infrastructure\Http\Controllers\Views\{
    LoginViewController,
    RegisterViewController
};

Route::middleware(['web', 'guest'])
    ->prefix('/')
    ->group(function () {
        Route::get('login', LoginViewController::class)->name('login');
        Route::get('register', RegisterViewController::class)->name('register');
    });

Route::middleware(['auth', 'verified'])
    ->get('/', HomeController::class)
    ->name('users.home');
