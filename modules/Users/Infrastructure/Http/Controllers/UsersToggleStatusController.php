<?php

namespace Modules\Users\Infrastructure\Http\Controllers;

use Modules\Users\Application\Services\UsersToggleStatusService;
use Illuminate\Http\Request;

class UsersToggleStatusController
{
    public function __construct(
        private UsersToggleStatusService $service,
    ) {}

    public function __invoke(Request $request, int $id)
    {
        try {
            $result = $this->service->execute($id);
            return response()->json([
                'success' => true,
                'data' => $result,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el usuario: ' . $th->getMessage(),
            ], 500);
        }
    }
}
