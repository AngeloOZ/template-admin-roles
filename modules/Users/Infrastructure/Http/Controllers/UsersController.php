<?php

namespace Modules\Users\Infrastructure\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\Users\Application\Services\UsersGetAllService;

class UsersController extends Controller
{
    public function __construct(
        protected UsersGetAllService $service
    ) {}

    public function __invoke(Request $request)
    {
        try {
            $users = $this->service->execute();
            return Inertia::render('users/index', [
                'users' => $users,
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
