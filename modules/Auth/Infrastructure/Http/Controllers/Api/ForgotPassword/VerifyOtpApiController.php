<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\Api\ForgotPassword;

use Illuminate\Http\JsonResponse;
use Modules\Auth\Application\PasswordRecoveryService;
use Modules\Auth\Infrastructure\Http\Requests\OtpValidateRequest;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;

class VerifyOtpApiController
{
    public function __construct(protected PasswordRecoveryService $service)
    {
    }

    public function __invoke(OtpValidateRequest $request): JsonResponse
    {
        try {
            $this->service->verifyOtp(
                $request->validated()['email'],
                $request->validated()['code']
            );

            return response()->json([
                'message' => 'Código OTP validado correctamente',
                'data' => null,
            ], 200);
        } catch (OtpException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'data' => null,
            ], $e->getCode() ?: 500);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al validar el código OTP',
                'data' => null,
            ], 500);
        }
    }
}
