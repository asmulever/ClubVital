<?php

namespace ClubVital\Application\Auth;

use ClubVital\Application\Exceptions\ConflictException;
use ClubVital\Domain\Auth\EmailVerificationToken;
use ClubVital\Domain\Auth\EmailVerificationTokenRepositoryInterface;
use ClubVital\Domain\Auth\PasswordHasherInterface;
use ClubVital\Domain\Auth\TokenGeneratorInterface;
use ClubVital\Domain\Notifications\EmailSenderInterface;
use ClubVital\Domain\Users\User;
use ClubVital\Domain\Users\UserRepositoryInterface;

class RegisterUserUseCase
{
    public function __construct(
        private UserRepositoryInterface $users,
        private PasswordHasherInterface $passwordHasher,
        private EmailVerificationTokenRepositoryInterface $tokens,
        private TokenGeneratorInterface $tokenGenerator,
        private EmailSenderInterface $mailer,
        private string $verificationBaseUrl
    ) {
    }

    public function __invoke(string $email, string $password): array
    {
        $normalizedEmail = strtolower($email);
        $existing = $this->users->findByEmail($normalizedEmail);
        if ($existing) {
            throw new ConflictException('El email ya está registrado.');
        }

        $passwordHash = $this->passwordHasher->hash($password);
        $user = User::register($normalizedEmail, $passwordHash);
        $user = $this->users->save($user);

        $tokenValue = $this->tokenGenerator->generate();
        $this->tokens->create(EmailVerificationToken::create($user->id(), $tokenValue));

        $verificationUrl = rtrim($this->verificationBaseUrl, '/') . '/api/auth/verify-email?token=' . $tokenValue;
        $this->mailer->send(
            $user->email(),
            'Verifica tu correo ClubVital',
            '<p>Bienvenido/a a ClubVital</p><p>Confirma tu correo haciendo clic <a href="' . $verificationUrl . '">aquí</a></p>'
        );

        return [
            'user_id' => $user->id(),
            'role' => $user->role(),
        ];
    }
}
