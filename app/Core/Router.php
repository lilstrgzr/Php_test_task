<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(
        string $uri,
        callable|array $action
    ): void {
        $this->addRoute(
            'GET',
            $uri,
            $action
        );
    }

    public function post(
        string $uri,
        callable|array $action
    ): void {
        $this->addRoute(
            'POST',
            $uri,
            $action
        );
    }

    public function put(
        string $uri,
        callable|array $action
    ): void {
        $this->addRoute(
            'PUT',
            $uri,
            $action
        );
    }

    public function delete(
        string $uri,
        callable|array $action
    ): void {
        $this->addRoute(
            'DELETE',
            $uri,
            $action
        );
    }

    private function addRoute(
        string $method,
        string $uri,
        callable|array $action
    ): void {
        $this->routes[$method][] = [
            'uri' => $uri,
            'action' => $action
        ];
    }

    public function dispatch(): void
    {
        $requestMethod =
            $_SERVER['REQUEST_METHOD'];

        $requestUri = parse_url(
            $_SERVER['REQUEST_URI'],
            PHP_URL_PATH
        );

        $routes =
            $this->routes[
                $requestMethod
            ] ?? [];

        foreach ($routes as $route) {

            $pattern = preg_replace(
                '/\{([a-zA-Z_]+)\}/',
                '([^\/]+)',
                $route['uri']
            );

            $pattern =
                '#^' . $pattern . '$#';

            if (
                preg_match(
                    $pattern,
                    $requestUri,
                    $matches
                )
            ) {

                array_shift($matches);

                $action =
                    $route['action'];

                if (
                    is_array($action)
                ) {

                    [
                        $controller,
                        $method
                    ] = $action;

                    $instance =
                        new $controller();

                    $instance
                        ->$method(
                            ...$matches
                        );

                    return;
                }

                call_user_func_array(
                    $action,
                    $matches
                );

                return;
            }
        }

        http_response_code(404);

        echo json_encode([
            'success' => false,
            'message' =>
                'Route not found'
        ]);
    }
}