<?php

namespace ClubVital\Infrastructure\Security;

use ClubVital\Domain\Auth\TokenGeneratorInterface;

class RandomTokenGenerator implements TokenGeneratorInterface
{
    public function generate(int $length = 40): string
    {
        $bytes = max(1, intdiv($length, 2));
        return bin2hex(random_bytes($bytes));
    }
}
