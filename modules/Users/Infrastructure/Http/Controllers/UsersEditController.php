<?php

namespace Modules\Users\Infrastructure\Http\Controllers;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use Modules\Users\Application\Services\UsersGetByIdService;
use App\Enums\UserType;
use App\Enums\DocumentType;
use Modules\Roles\Application\Services\RolesGetService;

class UsersEditController extends Controller
{
    public function __construct(
        protected UsersGetByIdService $service,
        protected RolesGetService $rolesGetService

    ) {}

    public function __invoke($id)
    {
        $user = $this->service->execute($id);

        $usersTypes = array_map(fn($type) => [
            'value' => $type->value,
            'label' => $type->label(),
        ], UserType::cases());

        $documentTypes = [
            [
                'value' => DocumentType::CEDULA->value,
                'label' => DocumentType::CEDULA->label(),
            ],
            [
                'value' => DocumentType::PASAPORTE->value,
                'label' => DocumentType::PASAPORTE->label(),
            ],
            [
                'value' => DocumentType::RUC->value,
                'label' => DocumentType::RUC->label(),
            ],
        ];

        return Inertia::render('users/create', [
            'user' => $user,
            'action' => 'update',
            'userTypes' => $usersTypes,
            'documentTypes' => $documentTypes,
            'roles' => $this->rolesGetService->execute(),
        ]);
    }
}
