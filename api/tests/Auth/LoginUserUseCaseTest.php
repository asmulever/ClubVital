<?php

require __DIR__ . '/../../bootstrap/autoload.php';

use ClubVital\Application\Auth\LoginUserUseCase;
use ClubVital\Domain\Auth\JwtTokenServiceInterface;
use ClubVital\Domain\Auth\PasswordHasherInterface;
use ClubVital\Domain\Users\User;
use ClubVital\Domain\Users\UserRepositoryInterface;

class TrackingUserRepository implements UserRepositoryInterface
{
    private array $users = [];
    public ?string $lastQueriedEmail = null;

    public function __construct(User ...$seedUsers)
    {
        foreach ($seedUsers as $user) {
            $this->save($user);
        }
    }

    public function findByEmail(string $email): ?User
    {
        $this->lastQueriedEmail = $email;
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
        $this->users[$user->email()] = $user;
        return $user;
    }
}

class TrackingPasswordHasher implements PasswordHasherInterface
{
    public ?string $plainReceived = null;
    public ?User $userReceived = null;

    public function hash(string $plainPassword): string
    {
        return $plainPassword;
    }

    public function verify(string $plainPassword, User $user): bool
    {
        $this->plainReceived = $plainPassword;
        $this->userReceived = $user;
        return $plainPassword === 'root' && $user->passwordHash() === 'root';
    }
}

class TrackingJwtService implements JwtTokenServiceInterface
{
    public ?User $userReceived = null;

    public function make(User $user): string
    {
        $this->userReceived = $user;
        return 'jwt-for-' . $user->email();
    }
}

$rootUser = new User(
    1,
    'root@example.com',
    'root',
    'administrator',
    true,
    new DateTimeImmutable('-1 day'),
    new DateTimeImmutable('-2 days'),
    new DateTimeImmutable('-1 day')
);

$repository = new TrackingUserRepository($rootUser);
$hasher = new TrackingPasswordHasher();
$jwt = new TrackingJwtService();
$useCase = new LoginUserUseCase($repository, $hasher, $jwt);

$result = $useCase('ROOT@EXAMPLE.COM', 'root');

assert($repository->lastQueriedEmail === 'root@example.com');
assert($hasher->plainReceived === 'root');
assert($hasher->userReceived === $rootUser);
assert($jwt->userReceived === $rootUser);

assert($result['token'] === 'jwt-for-root@example.com');
assert($result['role'] === 'administrator');
assert($result['email_verified'] === true);

echo "LoginUserUseCaseTest OK\n";
