<?php

namespace ClubVital\Domain\Auth;

use ClubVital\Domain\Users\User;

interface JwtTokenServiceInterface
{
    public function make(User $user): string;
}
