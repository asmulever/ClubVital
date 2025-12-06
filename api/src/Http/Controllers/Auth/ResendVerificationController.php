<?php

namespace ClubVital\Http\Controllers\Auth;

use ClubVital\Application\Auth\ResendVerificationEmailUseCase;
use ClubVital\Http\Controllers\Controller;

class ResendVerificationController extends Controller
{
    public function __construct(private ResendVerificationEmailUseCase $useCase)
    {
    }

    public function __invoke(): array
    {
        $input = $this->jsonInput();
        $email = $input['email'] ?? '';
        $result = ($this->useCase)($email);
        return $this->response($result);
    }
}
