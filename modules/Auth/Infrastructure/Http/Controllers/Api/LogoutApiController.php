<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Shared\Infrastructure\Http\Responses\ApiErrorResponse;
use Modules\Shared\Infrastructure\Http\Responses\ApiSuccessResponse;
use Symfony\Component\HttpFoundation\Response;

class LogoutApiController extends Controller
{
    public function __construct() {}

    public function __invoke()
    {
        try {
            /** @var \Modules\Users\Infrastructure\Eloquent\Models\User $user */
            $user = Auth::user();
            $user->tokens()->delete();
            Auth::logout();

            return (new ApiSuccessResponse(
                Response::HTTP_OK,
                "Sesión cerrada exitosamente",
                null
            ));
        } catch (\Throwable $th) {
            return (new ApiErrorResponse(
                Response::HTTP_INTERNAL_SERVER_ERROR,
                "Error al cerrar sesión: {$th->getMessage()}",
                $th
            ));
        }
    }
}
