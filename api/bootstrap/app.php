<?php

require __DIR__ . '/helpers.php';
require __DIR__ . '/load_env.php';
require __DIR__ . '/autoload.php';

date_default_timezone_set(env('APP_TIMEZONE', 'UTC'));

use ClubVital\Application\Auth\LoginUserUseCase;
use ClubVital\Application\Auth\RegisterUserUseCase;
use ClubVital\Application\Auth\ResendVerificationEmailUseCase;
use ClubVital\Application\Auth\VerifyEmailUseCase;
use ClubVital\Domain\Auth\EmailVerificationTokenRepositoryInterface;
use ClubVital\Domain\Auth\JwtTokenServiceInterface;
use ClubVital\Domain\Auth\PasswordHasherInterface;
use ClubVital\Domain\Auth\TokenGeneratorInterface;
use ClubVital\Domain\Notifications\EmailSenderInterface;
use ClubVital\Domain\Users\UserRepositoryInterface;
use ClubVital\Http\Controllers\Auth\LoginController;
use ClubVital\Http\Controllers\Auth\RegisterController;
use ClubVital\Http\Controllers\Auth\ResendVerificationController;
use ClubVital\Http\Controllers\Auth\VerifyEmailController;
use ClubVital\Http\Router;
use ClubVital\Infrastructure\Container\Container;
use ClubVital\Infrastructure\Mail\BrevoEmailSender;
use ClubVital\Infrastructure\Persistence\PdoEmailVerificationTokenRepository;
use ClubVital\Infrastructure\Persistence\PdoUserRepository;
use ClubVital\Infrastructure\Security\BcryptPasswordHasher;
use ClubVital\Infrastructure\Security\RandomTokenGenerator;
use ClubVital\Infrastructure\Security\SimpleJwtTokenService;
use PDO;

$appConfig = require __DIR__ . '/../config/app.php';
$dbConfig = require __DIR__ . '/../config/database.php';
$jwtConfig = require __DIR__ . '/../config/jwt.php';
$mailConfig = require __DIR__ . '/../config/mail.php';

$container = new Container();

$container->singleton(PDO::class, function () use ($dbConfig) {
    return new PDO($dbConfig['dsn'], $dbConfig['username'], $dbConfig['password'], $dbConfig['options']);
});

$container->singleton(UserRepositoryInterface::class, function ($c) {
    return new PdoUserRepository($c->get(PDO::class));
});

$container->singleton(EmailVerificationTokenRepositoryInterface::class, function ($c) {
    return new PdoEmailVerificationTokenRepository($c->get(PDO::class));
});

$container->singleton(PasswordHasherInterface::class, fn () => new BcryptPasswordHasher());
$container->singleton(TokenGeneratorInterface::class, fn () => new RandomTokenGenerator());
$container->singleton(JwtTokenServiceInterface::class, fn () => new SimpleJwtTokenService(
    env('JWT_SECRET', 'secret-key-change'),
    (int) $jwtConfig['ttl'],
    $jwtConfig['issuer']
));

$container->singleton(EmailSenderInterface::class, fn () => new BrevoEmailSender(
    $mailConfig['api_key'],
    $mailConfig['sender_email'],
    $mailConfig['sender_name']
));

$baseUrl = $appConfig['url'];

$container->set(RegisterUserUseCase::class, function ($c) use ($baseUrl) {
    return new RegisterUserUseCase(
        $c->get(UserRepositoryInterface::class),
        $c->get(PasswordHasherInterface::class),
        $c->get(EmailVerificationTokenRepositoryInterface::class),
        $c->get(TokenGeneratorInterface::class),
        $c->get(EmailSenderInterface::class),
        $baseUrl
    );
});

$container->set(LoginUserUseCase::class, function ($c) {
    return new LoginUserUseCase(
        $c->get(UserRepositoryInterface::class),
        $c->get(PasswordHasherInterface::class),
        $c->get(JwtTokenServiceInterface::class)
    );
});

$container->set(ResendVerificationEmailUseCase::class, function ($c) use ($baseUrl) {
    return new ResendVerificationEmailUseCase(
        $c->get(UserRepositoryInterface::class),
        $c->get(EmailVerificationTokenRepositoryInterface::class),
        $c->get(TokenGeneratorInterface::class),
        $c->get(EmailSenderInterface::class),
        $baseUrl
    );
});

$container->set(VerifyEmailUseCase::class, function ($c) {
    return new VerifyEmailUseCase(
        $c->get(EmailVerificationTokenRepositoryInterface::class),
        $c->get(UserRepositoryInterface::class)
    );
});

$container->set(RegisterController::class, fn ($c) => new RegisterController($c->get(RegisterUserUseCase::class)));
$container->set(LoginController::class, fn ($c) => new LoginController($c->get(LoginUserUseCase::class)));
$container->set(ResendVerificationController::class, fn ($c) => new ResendVerificationController($c->get(ResendVerificationEmailUseCase::class)));
$container->set(VerifyEmailController::class, fn ($c) => new VerifyEmailController($c->get(VerifyEmailUseCase::class)));

$container->singleton(Router::class, fn ($c) => new Router($c));

return $container;
