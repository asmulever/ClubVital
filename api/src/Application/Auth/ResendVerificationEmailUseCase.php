<?php

namespace ClubVital\Application\Auth;

use ClubVital\Domain\Auth\EmailVerificationToken;
use ClubVital\Domain\Auth\EmailVerificationTokenRepositoryInterface;
use ClubVital\Domain\Auth\TokenGeneratorInterface;
use ClubVital\Domain\Notifications\EmailSenderInterface;
use ClubVital\Domain\Users\UserRepositoryInterface;

class ResendVerificationEmailUseCase
{
    public function __construct(
        private UserRepositoryInterface $users,
        private EmailVerificationTokenRepositoryInterface $tokens,
        private TokenGeneratorInterface $tokenGenerator,
        private EmailSenderInterface $mailer,
        private string $verificationBaseUrl
    ) {
    }

    public function __invoke(string $email): array
    {
        $user = $this->users->findByEmail(strtolower($email));
        if (!$user) {
            return ['status' => 'ok'];
        }

        if ($user->isEmailVerified()) {
            return ['status' => 'already_verified'];
        }

        $tokenValue = $this->tokenGenerator->generate();
        $this->tokens->create(EmailVerificationToken::create($user->id(), $tokenValue));

        $verificationUrl = rtrim($this->verificationBaseUrl, '/') . '/api/auth/verify-email?token=' . $tokenValue;
        $this->mailer->send(
            $user->email(),
            'Verifica tu correo ClubVital',
            '<p>Confirma tu correo haciendo clic <a href="' . $verificationUrl . '">aquí</a></p>'
        );

        return ['status' => 'ok'];
    }
}
