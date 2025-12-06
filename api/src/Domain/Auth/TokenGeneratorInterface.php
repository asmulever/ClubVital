<?php

namespace ClubVital\Domain\Auth;

interface TokenGeneratorInterface
{
    public function generate(int $length = 40): string;
}
