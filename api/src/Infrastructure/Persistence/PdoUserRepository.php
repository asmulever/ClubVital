<?php

namespace ClubVital\Infrastructure\Persistence;

use ClubVital\Domain\Users\User;
use ClubVital\Domain\Users\UserRepositoryInterface;
use PDO;
use DateTimeImmutable;

class PdoUserRepository implements UserRepositoryInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $data = $stmt->fetch();
        return $data ? $this->mapRowToUser($data) : null;
    }

    public function findById(int $id): ?User
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();
        return $data ? $this->mapRowToUser($data) : null;
    }

    public function save(User $user): User
    {
        if ($user->id()) {
            $stmt = $this->pdo->prepare('UPDATE users SET email = :email, password_hash = :password_hash, role = :role, is_email_verified = :verified, verified_at = :verified_at, updated_at = :updated_at WHERE id = :id');
            $stmt->execute([
                'email' => $user->email(),
                'password_hash' => $user->passwordHash(),
                'role' => $user->role(),
                'verified' => $user->isEmailVerified() ? 1 : 0,
                'verified_at' => $user->verifiedAt()?->format('Y-m-d H:i:s'),
                'updated_at' => $user->updatedAt()->format('Y-m-d H:i:s'),
                'id' => $user->id(),
            ]);
            return $user;
        }

        $stmt = $this->pdo->prepare('INSERT INTO users (email, password_hash, role, is_email_verified, created_at, updated_at) VALUES (:email, :password_hash, :role, :verified, :created_at, :updated_at)');
        $stmt->execute([
            'email' => $user->email(),
            'password_hash' => $user->passwordHash(),
            'role' => $user->role(),
            'verified' => $user->isEmailVerified() ? 1 : 0,
            'created_at' => $user->createdAt()->format('Y-m-d H:i:s'),
            'updated_at' => $user->updatedAt()->format('Y-m-d H:i:s'),
        ]);

        return $user->withId((int) $this->pdo->lastInsertId());
    }

    private function mapRowToUser(array $row): User
    {
        return new User(
            (int) $row['id'],
            $row['email'],
            $row['password_hash'],
            $row['role'],
            (bool) $row['is_email_verified'],
            isset($row['verified_at']) ? new DateTimeImmutable($row['verified_at']) : null,
            new DateTimeImmutable($row['created_at']),
            new DateTimeImmutable($row['updated_at'])
        );
    }
}
