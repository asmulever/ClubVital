<?php

namespace ClubVital\Domain\Auth;

use DateInterval;
use DateTimeImmutable;

class EmailVerificationToken
{
    private ?int $id;
    private int $userId;
    private string $token;
    private DateTimeImmutable $expiresAt;
    private bool $used;

    public function __construct(
        ?int $id,
        int $userId,
        string $token,
        DateTimeImmutable $expiresAt,
        bool $used
    ) {
        $this->id = $id;
        $this->userId = $userId;
        $this->token = $token;
        $this->expiresAt = $expiresAt;
        $this->used = $used;
    }

    public static function create(int $userId, string $token, int $ttlHours = 24): self
    {
        $expiresAt = (new DateTimeImmutable())->add(new DateInterval('PT' . $ttlHours . 'H'));
        return new self(null, $userId, $token, $expiresAt, false);
    }

    public function id(): ?int
    {
        return $this->id;
    }

    public function userId(): int
    {
        return $this->userId;
    }

    public function token(): string
    {
        return $this->token;
    }

    public function expiresAt(): DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function isUsed(): bool
    {
        return $this->used;
    }

    public function markUsed(): void
    {
        $this->used = true;
    }

    public function isExpired(): bool
    {
        return $this->expiresAt < new DateTimeImmutable();
    }
}
