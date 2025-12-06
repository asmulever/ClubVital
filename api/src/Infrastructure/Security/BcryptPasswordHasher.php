<?php

namespace ClubVital\Infrastructure\Security;

use ClubVital\Domain\Auth\PasswordHasherInterface;
use ClubVital\Domain\Users\User;

class BcryptPasswordHasher implements PasswordHasherInterface
{
    public function hash(string $plainPassword): string
    {
        return password_hash($plainPassword, PASSWORD_BCRYPT);
    }

    public function verify(string $plainPassword, User $user): bool
    {
        return password_verify($plainPassword, $user->passwordHash());
    }
}
