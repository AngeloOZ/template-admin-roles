<?php

namespace Modules\Auth\Application;

use Illuminate\Support\Facades\Hash;
use Modules\Users\Domain\Contracts\Repositories\UsersRepository;

class RegisterService
{
    public function __construct(
        private UsersRepository $repository
    ) {}

    public function __invoke(
        string $name,
        string $email,
        string $password
    ) {
        $existingUser = $this->repository->findByEmail($email);
        
        if ($existingUser) {
            throw new \Exception('El email ya está registrado');
        }

        return $this->repository->store([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'is_active' => true,
        ]);
    }
}
