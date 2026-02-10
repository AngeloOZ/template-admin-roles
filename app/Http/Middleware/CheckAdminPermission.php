<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Usuario no autenticado');
        }

        // Super admin siempre puede pasar
        if ($user->isSuperAdmin()) {
            return $next($request);
        }

        // Si no es super admin, verificar permiso específico
        if (!$user->can($permission)) {
            abort(403, 'Usuario no tiene permisos suficientes');
        }

        return $next($request);
    }
}
