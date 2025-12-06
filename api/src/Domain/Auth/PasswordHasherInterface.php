<?php

namespace ClubVital\Domain\Auth;

use ClubVital\Domain\Users\User;

interface PasswordHasherInterface
{
    public function hash(string $plainPassword): string;

    public function verify(string $plainPassword, User $user): bool;
}
