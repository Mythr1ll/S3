<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, callable|array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable|array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function put(string $path, callable|array $handler): void
    {
        $this->routes['PUT'][$path] = $handler;
    }

    public function delete(string $path, callable|array $handler): void
    {
        $this->routes['DELETE'][$path] = $handler;
    }

    public function dispatch(string $method, string $path): void
    {
        $path = '/' . trim(rawurldecode(parse_url($path, PHP_URL_PATH)), '/');
        if ($path === '//') {
            $path = '/';
        }

        $handlers = $this->routes[$method] ?? [];
        $handler = $handlers[$path] ?? null;

        if ($handler === null) {
            http_response_code(404);
            echo '<h1>404</h1><p>Page introuvable.</p>';
            return;
        }

        if (is_array($handler)) {
            [$controller, $action] = $handler;
            (new $controller())->{$action}();
            return;
        }

        $handler();
    }
}
