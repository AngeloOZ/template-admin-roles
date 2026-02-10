<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Auth\Application\LoginService;
use Modules\Auth\Infrastructure\Http\Requests\LoginRequest;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

/**
 * @group Authentication
 * 
 * Endpoints para autenticación de usuarios
 */
class LoginApiController extends Controller
{
    public function __construct(
        private LoginService $service,
    ) {}

    public function __invoke(LoginRequest $request): JsonResponse
    {
        try {

            $user = $this->service->execute(
                $request->email,
                $request->password,
                $request->boolean('remember', false),
            );

            $userModel = $user->getModel();
            $userModel->load(['roles']);
            // $userModel->tokens()->where('name', 'api')->delete();
            $token = $userModel->createToken('api')?->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Inicio de sesión exitoso',
                'token' => $token,
                'data' => $userModel->toArray(),
            ], Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $e->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
