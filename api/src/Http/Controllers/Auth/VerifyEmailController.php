<?php

namespace ClubVital\Http\Controllers\Auth;

use ClubVital\Application\Auth\VerifyEmailUseCase;
use ClubVital\Http\Controllers\Controller;

class VerifyEmailController extends Controller
{
    public function __construct(private VerifyEmailUseCase $useCase)
    {
    }

    public function __invoke(): array
    {
        $token = $_GET['token'] ?? '';
        $result = ($this->useCase)($token);
        return $this->response($result);
    }
}
