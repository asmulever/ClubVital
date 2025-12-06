<?php

namespace ClubVital\Http\Controllers\Auth;

use ClubVital\Application\Auth\LoginUserUseCase;
use ClubVital\Http\Controllers\Controller;

class LoginController extends Controller
{
    public function __construct(private LoginUserUseCase $useCase)
    {
    }

    public function __invoke(): array
    {
        $input = $this->jsonInput();
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        $result = ($this->useCase)($email, $password);
        return $this->response($result);
    }
}
