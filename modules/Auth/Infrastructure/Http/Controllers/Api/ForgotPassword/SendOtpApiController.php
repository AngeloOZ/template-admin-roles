<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\Api\ForgotPassword;

use Illuminate\Http\JsonResponse;
use Modules\Auth\Application\PasswordRecoveryService;
use Modules\Auth\Infrastructure\Http\Requests\OtpGenerateRequest;
use Modules\Shared\Infrastructure\Otp\Exceptions\OtpException;

class SendOtpApiController
{
    public function __construct(protected PasswordRecoveryService $service) {}

    public function __invoke(OtpGenerateRequest $request): JsonResponse
    {
        try {
            $email = $request->validated()['email'];
            $result = $this->service->sendOtp($email);
            return response()->json([
                'message' => 'Código OTP generado correctamente',
                'data' => $result,
            ], 200);
        } catch (OtpException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'data' => null,
            ], $e->getCode() ?: 500);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al generar el código OTP',
                'data' => null,
            ], 500);
        }
    }
}
