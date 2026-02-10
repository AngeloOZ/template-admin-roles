<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Laravel\Sanctum\PersonalAccessToken;

class HandleSanctumAuthFail
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Obtener el token Bearer
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Token no proporcionado',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // Validar token con Sanctum
        $personalAccessToken = PersonalAccessToken::findToken($token);

        if (!$personalAccessToken) {
            return response()->json([
                'success' => false,
                'message' => 'Token inválido',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // Verificar si está expirado
        if ($personalAccessToken->expires_at && $personalAccessToken->expires_at->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Token expirado',
            ], Response::HTTP_UNAUTHORIZED);
        }

        // Establecer el usuario en el request
        $request->setUserResolver(function () use ($personalAccessToken) {
            return $personalAccessToken->tokenable;
        });

        return $next($request);
    }
}
