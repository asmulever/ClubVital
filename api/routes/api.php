<?php

use ClubVital\Http\Router;
use ClubVital\Http\Controllers\Auth\RegisterController;
use ClubVital\Http\Controllers\Auth\LoginController;
use ClubVital\Http\Controllers\Auth\ResendVerificationController;
use ClubVital\Http\Controllers\Auth\VerifyEmailController;

/** @var Router $router */
$router->add('POST', '/api/auth/register', RegisterController::class);
$router->add('POST', '/api/auth/login', LoginController::class);
$router->add('POST', '/api/auth/resend-verification', ResendVerificationController::class);
$router->add('GET', '/api/auth/verify-email', VerifyEmailController::class);
