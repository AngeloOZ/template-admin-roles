<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\Api\ForgotPassword;

use Illuminate\Http\JsonResponse;
use Modules\Auth\Application\PasswordRecoveryService;
use Modules\Auth\Infrastructure\Http\Requests\PasswordRecoveryApiResetRequest;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;

class ResetPasswordApiController
{
    public function __construct(protected PasswordRecoveryService $service)
    {
    }

    public function __invoke(PasswordRecoveryApiResetRequest $request): JsonResponse
    {
        try {
            $this->service->resetPassword(
                $request->validated()['email'],
                $request->validated()['password'],
                otpVerified: true
            );

            return response()->json([
                'message' => 'Contraseña restablecida correctamente',
                'data' => null,
            ], 200);
        } catch (OtpException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'data' => null,
            ], $e->getCode() ?: 500);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al restablecer la contraseña',
                'data' => null,
            ], 500);
        }
    }
}
