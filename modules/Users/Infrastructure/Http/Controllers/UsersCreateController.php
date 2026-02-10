<?php

namespace Modules\Users\Infrastructure\Http\Controllers;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Enums\UserType;
use App\Enums\DocumentType;
use Modules\Roles\Application\Services\RolesGetService;

class UsersCreateController extends Controller
{
    public function __construct(
        protected RolesGetService $rolesGetService
    ) {}

    public function __invoke()
    {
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
            'action' => 'create',
            'userTypes' => $usersTypes,
            'documentTypes' => $documentTypes,
            'roles' => $this->rolesGetService->execute(),
        ]);
    }
}
