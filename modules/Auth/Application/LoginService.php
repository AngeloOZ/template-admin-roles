<?php

namespace Modules\Auth\Application;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Modules\Users\Domain\Contracts\Repositories\UsersRepository;
use Symfony\Component\HttpFoundation\Response;

class LoginService
{
    public function __construct(
        private UsersRepository $repository
    ) {}

    public function execute(
        string $email,
        string $password,
        bool $remember = false,
        array $allowedTypesUser = []
    ) {
        $user = $this->repository->findByEmail($email);

        if (!$user) {
            throw new \Exception('Credenciales inválidas', Response::HTTP_UNAUTHORIZED);
        }

        if (!empty($allowedTypesUser) && !in_array($user->getUserType(), $allowedTypesUser)) {
            throw new \Exception('Este tipo de usuario no puede iniciar sesión', Response::HTTP_FORBIDDEN);
        }

        if (!Hash::check($password, $user->getPassword())) {
            throw new \Exception('Credenciales inválidas', Response::HTTP_UNAUTHORIZED);
        }

        if (!$user->isActive()) {
            throw new \Exception('Usuario inactivo', Response::HTTP_FORBIDDEN);
        }

        // Iniciar sesión
        Auth::loginUsingId($user->getId(), $remember);

        return $user;
    }
}
