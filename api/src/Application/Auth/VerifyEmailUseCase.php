<?php

namespace ClubVital\Application\Auth;

use ClubVital\Application\Exceptions\BadRequestException;
use ClubVital\Domain\Auth\EmailVerificationTokenRepositoryInterface;
use ClubVital\Domain\Users\UserRepositoryInterface;

class VerifyEmailUseCase
{
    public function __construct(
        private EmailVerificationTokenRepositoryInterface $tokens,
        private UserRepositoryInterface $users
    ) {
    }

    public function __invoke(string $token): array
    {
        $verification = $this->tokens->findValidToken($token);
        if (!$verification) {
            throw new BadRequestException('invalid_or_expired_token');
        }

        $user = $this->users->findById($verification->userId());
        if (!$user) {
            throw new BadRequestException('invalid_or_expired_token');
        }

        if ($verification->isExpired() || $verification->isUsed()) {
            throw new BadRequestException('invalid_or_expired_token');
        }

        $user->markEmailVerified();
        $user->touchUpdatedAt();
        $this->users->save($user);

        $verification->markUsed();
        $this->tokens->markUsed($verification);

        return [
            'status' => 'verified',
            'new_role' => $user->role(),
        ];
    }
}
