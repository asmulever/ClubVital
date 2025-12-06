<?php

namespace ClubVital\Domain\Auth;

interface EmailVerificationTokenRepositoryInterface
{
    public function create(EmailVerificationToken $token): EmailVerificationToken;

    public function findValidToken(string $token): ?EmailVerificationToken;

    public function markUsed(EmailVerificationToken $token): void;
}
