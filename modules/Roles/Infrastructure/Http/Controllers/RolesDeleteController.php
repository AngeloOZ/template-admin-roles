<?php

namespace Modules\Roles\Infrastructure\Http\Controllers;

use Modules\Roles\Application\Services\RolesDeleteService;
use Modules\Roles\Infrastructure\Http\Requests\RolesDeleteRequest;

class RolesDeleteController
{
    public function __construct(
        protected RolesDeleteService $service
    ) {}

    public function __invoke(RolesDeleteRequest $request, int $id)
    {
        try {
            $result = $this->service->execute($id);
            return redirect()->route('roles.index')
                ->with('success', $result['message']);
        } catch (\Exception $exception) {
            return redirect()->back()
                ->with('error', $exception->getMessage())
                ->withErrors([$exception->getMessage()], 'message');
        }
    }
}
