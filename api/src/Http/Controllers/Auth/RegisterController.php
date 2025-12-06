<?php

namespace ClubVital\Http\Controllers\Auth;

use ClubVital\Application\Auth\RegisterUserUseCase;
use ClubVital\Http\Controllers\Controller;

class RegisterController extends Controller
{
    public function __construct(private RegisterUserUseCase $useCase)
    {
    }

    public function __invoke(): array
    {
        $input = $this->jsonInput();
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            return $this->response(['error' => 'datos_invalidos'], 422);
        }

        $result = ($this->useCase)($email, $password);
        return $this->response($result, 201);
    }
}
