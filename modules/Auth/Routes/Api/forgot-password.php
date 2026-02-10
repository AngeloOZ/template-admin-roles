<?php

use Illuminate\Support\Facades\Route;
use Modules\Auth\Infrastructure\Http\Controllers\Api\ForgotPassword\{
    SendOtpApiController,
    VerifyOtpApiController,
    ResetPasswordApiController,
    ResendOtpApiController
};

Route::prefix('password-recovery')
    ->name('api.password-recovery.')
    ->group(function () {
        Route::post('otp/send', SendOtpApiController::class)
            ->middleware('throttle:3,60')
            ->name('otp.send');

        Route::post('otp/verify', VerifyOtpApiController::class)
            ->name('otp.verify');

        Route::post('otp/resend', ResendOtpApiController::class)
            ->middleware('throttle:3,60')
            ->name('otp.resend');

        Route::post('reset', ResetPasswordApiController::class)
            ->middleware('throttle:10,60')
            ->name('reset');
    });
