<?php

namespace ClubVital\Infrastructure\Security;

use ClubVital\Domain\Auth\JwtTokenServiceInterface;
use ClubVital\Domain\Users\User;

class SimpleJwtTokenService implements JwtTokenServiceInterface
{
    public function __construct(private string $secret, private int $ttl, private string $issuer)
    {
    }

    public function make(User $user): string
    {
        $issuedAt = time();
        $payload = [
            'iss' => $this->issuer,
            'iat' => $issuedAt,
            'exp' => $issuedAt + $this->ttl,
            'sub' => $user->id(),
            'email' => $user->email(),
            'role' => $user->role(),
            'email_verified' => $user->isEmailVerified(),
        ];

        $header = ['typ' => 'JWT', 'alg' => 'HS256'];
        $segments = [
            $this->base64UrlEncode(json_encode($header, JSON_THROW_ON_ERROR)),
            $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR)),
        ];

        $signingInput = implode('.', $segments);
        $signature = hash_hmac('sha256', $signingInput, $this->secret, true);
        $segments[] = $this->base64UrlEncode($signature);

        return implode('.', $segments);
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
}
