<?php
class Router
{
    protected $routes = [];

    public function add($method, $route, $callback)
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'route' => $route,
            'callback' => $callback
        ];
    }

    public function dispatch($uri)
    {
        // Remove query string and base path
        $uri = parse_url($uri, PHP_URL_PATH);
        $basePath = '/grammar/public/';
        if (strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }
        $uri = trim($uri, '/');

        foreach ($this->routes as $route) {
            if ($_SERVER['REQUEST_METHOD'] !== $route['method']) {
                continue;
            }
            // Simple exact match (we'll keep using query strings for id and level)
            if ($route['route'] === $uri) {
                call_user_func($route['callback']);
                return;
            }
        }

        http_response_code(404);
        echo "404 - Page not found";
    }
}