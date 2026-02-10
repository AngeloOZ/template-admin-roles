<?php

namespace Modules\Roles\Infrastructure\Http\Controllers;

use Modules\Roles\Application\Services\RolesStoreService;
use Modules\Roles\Infrastructure\Http\Requests\RolesStoreRequest;

class RolesStoreController
{
    public function __construct(private RolesStoreService $service) {}

    public function __invoke(RolesStoreRequest $request)
    {
        try {
            $result = $this->service->execute($request);
            return redirect()->route('roles.index');
        } catch (\Throwable $th) {
            return redirect()->back()
                ->withErrors(['message' => "No se pudo crear el rol. {$th->getMessage()}"]);
        }
    }
}
