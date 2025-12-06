<?php

namespace ClubVital\Application\Auth;

use ClubVital\Application\Exceptions\AuthenticationException;
use ClubVital\Domain\Auth\JwtTokenServiceInterface;
use ClubVital\Domain\Auth\PasswordHasherInterface;
use ClubVital\Domain\Users\UserRepositoryInterface;

class LoginUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $users,
        private PasswordHasherInterface $passwordHasher,
        private JwtTokenServiceInterface $jwt
    ) {
    }

    public function __invoke(string $email, string $password): array
    {
        $user = $this->users->findByEmail(strtolower($email));
        if (!$user || !$this->passwordHasher->verify($password, $user)) {
            throw new AuthenticationException('Credenciales inválidas');
        }

        $token = $this->jwt->make($user);

        return [
            'token' => $token,
            'role' => $user->role(),
            'email_verified' => $user->isEmailVerified(),
        ];
    }
}
