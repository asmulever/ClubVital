<?php

namespace ClubVital\Http\Controllers;

abstract class Controller
{
    protected function jsonInput(): array
    {
        $content = file_get_contents('php://input');
        if (!$content) {
            return [];
        }

        $data = json_decode($content, true);
        return is_array($data) ? $data : [];
    }

    protected function response(array $body, int $status = 200): array
    {
        return ['body' => $body, 'status' => $status];
    }
}
