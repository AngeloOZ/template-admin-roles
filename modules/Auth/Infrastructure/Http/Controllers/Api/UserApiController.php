<?php

namespace Modules\Auth\Infrastructure\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Shared\Infrastructure\Http\Responses\ApiSuccessResponse;
use Modules\Shared\Infrastructure\Http\Responses\ApiErrorResponse;
use Symfony\Component\HttpFoundation\Response;

class UserApiController extends Controller
{
    public function __construct() {}

    public function __invoke(Request $request)
    {
        try {
            $user = $request->user();

            if (! $user) {
                return new ApiErrorResponse(
                    Response::HTTP_UNAUTHORIZED,
                    'Usuario no autenticado',
                    null,
                    null
                );
            }

            $relationsToLoad = ['roles', 'roles.permissions'];

            $user->load($relationsToLoad);

            return new ApiSuccessResponse(
                Response::HTTP_OK,
                'Usuario obtenido correctamente',
                $user->toArray()
            );
        } catch (\Throwable $th) {
            return new ApiErrorResponse(
                Response::HTTP_INTERNAL_SERVER_ERROR,
                "Error obteniendo usuario: {$th->getMessage()}",
                null,
                $th
            );
        }
    }
}
