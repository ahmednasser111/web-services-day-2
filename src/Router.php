<?php

namespace App;

class Router
{
    private array $routes = [];

    public function get(string $uri, array $action): void
    {
        $this->addRoute('GET', $uri, $action);
    }

    public function post(string $uri, array $action): void
    {
        $this->addRoute('POST', $uri, $action);
    }

    public function put(string $uri, array $action): void
    {
        $this->addRoute('PUT', $uri, $action);
    }

    public function delete(string $uri, array $action): void
    {
        $this->addRoute('DELETE', $uri, $action);
    }

    private function addRoute(string $method, string $uri, array $action): void
    {
        $this->routes[] = [
            'method'     => $method,
            'uri'        => $uri,
            'controller' => $action[0],
            'action'     => $action[1],
            'protected'  => $action[2] ?? false,
        ];
    }

    public function resolve(string $method, string $uri): void
    {
        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{([a-zA-Z_]+)\}/', '([^/]+)', $route['uri']);
            $pattern = '#^' . $pattern . '$#';

            if ($route['method'] === $method && preg_match($pattern, $uri, $matches)) {
                array_shift($matches);

                if ($route['protected']) {
                    $auth = new Auth();
                    $user = $auth->authenticate();
                    if (!$user) {
                        return;
                    }
                    $GLOBALS['auth_user'] = $user;
                }

                $controller = new $route['controller']();
                call_user_func_array([$controller, $route['action']], $matches);
                return;
            }
        }

        Response::json(404, false, null, 'Route not found');
    }
}
