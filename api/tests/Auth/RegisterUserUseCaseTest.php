<?php

require __DIR__ . '/../../bootstrap/autoload.php';

use ClubVital\Application\Auth\RegisterUserUseCase;
use ClubVital\Domain\Auth\EmailVerificationToken;
use ClubVital\Domain\Auth\EmailVerificationTokenRepositoryInterface;
use ClubVital\Domain\Auth\PasswordHasherInterface;
use ClubVital\Domain\Auth\TokenGeneratorInterface;
use ClubVital\Domain\Notifications\EmailSenderInterface;
use ClubVital\Domain\Users\User;
use ClubVital\Domain\Users\UserRepositoryInterface;

class InMemoryUserRepository implements UserRepositoryInterface
{
    public array $users = [];
    private int $nextId = 1;

    public function findByEmail(string $email): ?User
    {
        return $this->users[$email] ?? null;
    }

    public function findById(int $id): ?User
    {
        foreach ($this->users as $user) {
            if ($user->id() === $id) {
                return $user;
            }
        }
        return null;
    }

    public function save(User $user): User
    {
        if (!$user->id()) {
            $user = $user->withId($this->nextId++);
        }
        $this->users[$user->email()] = $user;
        return $user;
    }
}

class InMemoryTokenRepository implements EmailVerificationTokenRepositoryInterface
{
    public array $tokens = [];

    public function create(EmailVerificationToken $token): EmailVerificationToken
    {
        $this->tokens[$token->token()] = $token;
        return $token;
    }

    public function findValidToken(string $token): ?EmailVerificationToken
    {
        return $this->tokens[$token] ?? null;
    }

    public function markUsed(EmailVerificationToken $token): void
    {
        // noop for test
    }
}

class PlainHasher implements PasswordHasherInterface
{
    public function hash(string $plainPassword): string
    {
        return 'hashed-' . $plainPassword;
    }

    public function verify(string $plainPassword, User $user): bool
    {
        return $user->passwordHash() === $this->hash($plainPassword);
    }
}

class FakeTokenGenerator implements TokenGeneratorInterface
{
    public function generate(int $length = 40): string
    {
        return str_repeat('a', $length);
    }
}

class FakeMailer implements EmailSenderInterface
{
    public array $messages = [];

    public function send(string $to, string $subject, string $htmlBody, ?string $textBody = null): bool
    {
        $this->messages[] = compact('to', 'subject');
        return true;
    }
}

$users = new InMemoryUserRepository();
$tokens = new InMemoryTokenRepository();
$hasher = new PlainHasher();
$generator = new FakeTokenGenerator();
$mailer = new FakeMailer();
$useCase = new RegisterUserUseCase($users, $hasher, $tokens, $generator, $mailer, 'http://localhost');

$result = $useCase('tester@example.com', 'password123');

assert($result['role'] === 'halfuser');
assert($result['user_id'] === 1);
assert(count($mailer->messages) === 1);

echo "RegisterUserUseCaseTest OK\n";
