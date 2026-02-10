<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Modules\Users\Infrastructure\Eloquent\Mappers\UsersMapper;
use App\Traits\NavigationTrait;

class HandleInertiaRequests extends Middleware
{
    use NavigationTrait;
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        [$message, $author] = str(Inspiring::quotes()->random())->explode('-');

        $modelUser = $request->user();

        if ($modelUser) {
            $modelUser->load(['roles', 'permissions']);
        }

        $user = $modelUser ? UsersMapper::toEntity($modelUser) : null;

        $permissions = $modelUser ? $modelUser->getAllPermissions()->pluck('name')->toArray() : [];

        $flash = [
            'success' => $request->session()->get('success'),
            'error' => $request->session()->get('error'),
            'warning' => $request->session()->get('warning'),
            'info' => $request->session()->get('info'),
        ];

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'quote' => ['message' => trim($message), 'author' => trim($author)],
            'auth' => [
                'user' => $user?->toArray(),
                'permissions' => $permissions,
            ],
            'navigation' => fn() => $request->user() ? $this->navigations() : [],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'flash' => $flash,
        ];
    }
}
