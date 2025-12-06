<?php

namespace ClubVital\Infrastructure\Persistence;

use ClubVital\Domain\Auth\EmailVerificationToken;
use ClubVital\Domain\Auth\EmailVerificationTokenRepositoryInterface;
use DateTimeImmutable;
use PDO;

class PdoEmailVerificationTokenRepository implements EmailVerificationTokenRepositoryInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function create(EmailVerificationToken $token): EmailVerificationToken
    {
        $stmt = $this->pdo->prepare('INSERT INTO email_verifications (user_id, token, expires_at, used, created_at) VALUES (:user_id, :token, :expires_at, :used, :created_at)');
        $stmt->execute([
            'user_id' => $token->userId(),
            'token' => $token->token(),
            'expires_at' => $token->expiresAt()->format('Y-m-d H:i:s'),
            'used' => $token->isUsed() ? 1 : 0,
            'created_at' => (new DateTimeImmutable())->format('Y-m-d H:i:s'),
        ]);

        return $token;
    }

    public function findValidToken(string $token): ?EmailVerificationToken
    {
        $stmt = $this->pdo->prepare('SELECT * FROM email_verifications WHERE token = :token LIMIT 1');
        $stmt->execute(['token' => $token]);
        $data = $stmt->fetch();
        if (!$data) {
            return null;
        }

        return new EmailVerificationToken(
            (int) $data['id'],
            (int) $data['user_id'],
            $data['token'],
            new DateTimeImmutable($data['expires_at']),
            (bool) $data['used']
        );
    }

    public function markUsed(EmailVerificationToken $token): void
    {
        $stmt = $this->pdo->prepare('UPDATE email_verifications SET used = 1 WHERE id = :id');
        $stmt->execute(['id' => $token->id()]);
    }
}
