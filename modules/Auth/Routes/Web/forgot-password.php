<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Infrastructure\Http\Controllers\ForgotPassword\{
    ShowForgotPasswordController,
    ShowOtpController,
    ShowResetPasswordController,
    SendOtpController,
    VerifyOtpController,
    ResendOtpController,
    ResetPasswordController
};

Route::middleware(['web', 'guest'])
    ->prefix('/')
    ->group(function () {
        Route::get('forgot', ShowForgotPasswordController::class)->name('forgot');
        
        Route::get('forgot-password', ShowForgotPasswordController::class)->name('password.request');
        Route::get('code', ShowOtpController::class)->name('code');
        Route::get('newpassword', ShowResetPasswordController::class)->name('newpassword');

        Route::post('forgot', SendOtpController::class)->name('auth.forgot.send');
        Route::post('code', VerifyOtpController::class)->name('auth.forgot.verify');
        Route::post('newpassword', ResetPasswordController::class)->name('auth.forgot.reset');
        Route::post('code/resend', ResendOtpController::class)->name('auth.forgot.resend');
    });
