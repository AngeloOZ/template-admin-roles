<?php

namespace Modules\Users\Infrastructure\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Users\Application\Services\UsersDeleteService;
use Modules\Users\Infrastructure\Http\Requests\UsersDeleteRequest;

class UsersDeleteController extends Controller
{
    public function __construct(
        protected UsersDeleteService $service
    ) {}

    public function __invoke(UsersDeleteRequest $request, int $id)
    {
        try {
            $result = $this->service->execute($id);
            return redirect()->route('users.index')
                ->with('success', $result['message']);
        } catch (\Exception $exception) {
            return redirect()->back()
                ->with('error', $exception->getMessage())
                ->withErrors([$exception->getMessage()], 'message');
        }
    }
}
