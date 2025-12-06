<?php

namespace ClubVital\Http;

use ClubVital\Infrastructure\Container\Container;
use Throwable;

class Router
{
    /** @var array<string, array<string, array{controller: string, action: string}>> */
    private array $routes = [];

    public function __construct(private Container $container)
    {
    }

    public function add(string $method, string $path, string $controller, string $action = '__invoke'): void
    {
        $this->routes[strtoupper($method)][$path] = [
            'controller' => $controller,
            'action' => $action,
        ];
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        $route = $this->routes[$method][$path] ?? null;

        if (!$route) {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'not_found']);
            return;
        }

        try {
            $controller = $this->container->get($route['controller']);
            $response = $controller->{$route['action']}();
            $this->sendJson($response['body'] ?? [], $response['status'] ?? 200);
        } catch (Throwable $e) {
            $status = $this->mapExceptionToStatus($e);
            $this->sendJson(['error' => $e->getMessage()], $status);
        }
    }

    private function sendJson(array $payload, int $status): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($payload);
    }

    private function mapExceptionToStatus(Throwable $e): int
    {
        return match (true) {
            $e instanceof \ClubVital\Application\Exceptions\AuthenticationException => 401,
            $e instanceof \ClubVital\Application\Exceptions\BadRequestException => 400,
            $e instanceof \ClubVital\Application\Exceptions\ConflictException => 409,
            default => 500,
        };
    }
}
