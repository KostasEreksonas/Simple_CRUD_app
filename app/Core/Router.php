<?php
namespace App\Core;

class Router {
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, string $handler): void {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, string $handler): void {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $uri, string $method): void {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $handler = $this->routes[$method][$path] ?? null;
        if (!$handler) {
            http_response_code(404);
            echo 'Not found';
            return;
        }
        [$controllerName, $methodName] = explode('@', $handler, 2);
        $fqcn = 'App\\Controllers\\' . $controllerName;
        $controller = new $fqcn();
        $controller->$methodName();
    }
}
