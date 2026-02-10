<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Modules\Auth\Application\RegisterService;
use Modules\Auth\Infrastructure\Http\Requests\RegisterRequest;

/**
 * @group Authentication
 */
class RegisterApiController extends Controller
{
    public function __construct(
        private RegisterService $service
    ) {}

    /**
     * Registro de usuario
     * 
     * Crea una nueva cuenta de usuario y lo autentica automáticamente.
     * 
     * @bodyParam name string required Nombre completo del usuario. Example: John Doe
     * @bodyParam email string required Email del usuario. Example: john@example.com
     * @bodyParam password string required Contraseña (mínimo 8 caracteres). Example: password123
     * @bodyParam password_confirmation string required Confirmación de contraseña. Example: password123
     * 
     * @response 201 scenario="Registro exitoso" {
     *   "success": true,
     *   "message": "Usuario registrado exitosamente",
     *   "data": {
     *     "id": 2,
     *     "name": "John Doe",
     *     "email": "john@example.com",
     *     "is_active": true
     *   }
     * }
     * 
     * @response 400 scenario="Email ya registrado" {
     *   "success": false,
     *   "message": "El email ya está registrado"
     * }
     * 
     * @response 422 scenario="Validación fallida" {
     *   "message": "The email field is required. (and 1 more error)",
     *   "errors": {
     *     "email": ["The email field is required."],
     *     "password": ["The password field is required."]
     *   }
     * }
     */
    public function __invoke(RegisterRequest $request): JsonResponse
    {
        try {
            $user = $this->service->__invoke(
                $request->name,
                $request->email,
                $request->password
            );

            // Iniciar sesión automáticamente después del registro
            Auth::loginUsingId($user->getId());

            return response()->json([
                'success' => true,
                'message' => 'Usuario registrado exitosamente',
                'data' => [
                    'id' => $user->getId(),
                    'name' => $user->getName(),
                    'email' => $user->getEmail(),
                    'is_active' => $user->isActive(),
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
