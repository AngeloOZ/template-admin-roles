<?php

namespace Modules\Users\Application\Services;

use Modules\Users\Domain\Contracts\Repositories\UsersRepository;

class UsersUpdateService
{
    public function __construct(
        private UsersRepository $usersRepository,
    ) {}

    /**
     * Actualizar usuario desde datos validados del Request
     */
    public function execute(int $userId, array $data): array
    {
        $transformedData = $this->transformData($data);

        $user = $this->usersRepository->update($userId, $transformedData);
        
        return $user->toArray();
    }

    /**
     * Transforma datos de camelCase a snake_case para la base de datos
     */
    private function transformData(array $data): array
    {
        $transformed = [
            'first_name' => $data['firstName'] ?? null,
            'last_name' => $data['lastName'] ?? null,
            'email' => $data['email'] ?? null,
            'password' => $data['password'] ?? null,
            'user_type' => $data['userType'] ?? 'admin',
            'phone' => $data['phone'] ?? null,
            'document_type' => $data['documentType'] ?? null,
            'document_number' => $data['documentNumber'] ?? null,
            'profile_photo_url' => $data['profilePhotoUrl'] ?? null,
            'status' => $data['status'] ?? 'active',
            'rol' => $data['rol'] ?? null,
        ];

        return array_filter($transformed, fn($value) => $value !== null);
    }
}
