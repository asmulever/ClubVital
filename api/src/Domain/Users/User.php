<?php

namespace ClubVital\Domain\Users;

use DateTimeImmutable;

class User
{
    private ?int $id;
    private string $email;
    private string $passwordHash;
    private string $role;
    private bool $emailVerified;
    private ?DateTimeImmutable $verifiedAt;
    private DateTimeImmutable $createdAt;
    private DateTimeImmutable $updatedAt;

    public function __construct(
        ?int $id,
        string $email,
        string $passwordHash,
        string $role,
        bool $emailVerified,
        ?DateTimeImmutable $verifiedAt,
        DateTimeImmutable $createdAt,
        DateTimeImmutable $updatedAt
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->passwordHash = $passwordHash;
        $this->role = $role;
        $this->emailVerified = $emailVerified;
        $this->verifiedAt = $verifiedAt;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public static function register(string $email, string $passwordHash): self
    {
        $now = new DateTimeImmutable();
        return new self(null, strtolower($email), $passwordHash, 'halfuser', false, null, $now, $now);
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function passwordHash(): string
    {
        return $this->passwordHash;
    }

    public function role(): string
    {
        return $this->role;
    }

    public function isEmailVerified(): bool
    {
        return $this->emailVerified;
    }

    public function verifiedAt(): ?DateTimeImmutable
    {
        return $this->verifiedAt;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function withId(int $id): self
    {
        $clone = clone $this;
        $clone->id = $id;
        return $clone;
    }

    public function markEmailVerified(): void
    {
        $this->emailVerified = true;
        $this->verifiedAt = new DateTimeImmutable();
        if ($this->role === 'halfuser') {
            $this->role = 'fulluser';
        }
    }

    public function promoteToAdministrator(): void
    {
        $this->role = 'administrator';
    }

    public function touchUpdatedAt(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }
}
