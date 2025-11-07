<?php

namespace Core;

class Router
{
    private array $routes = [];
    private string $projectRoot = '';

    public function __construct(string $projectRoot = '')
    {
        $this->projectRoot = rtrim($projectRoot, '/');
    }

    public function add(string $method, string $pattern, callable|array $handler): void
    {
        $pattern = preg_replace('#\{([\w]+)\}#', '(?P<$1>[^/]+)', $pattern);
        $pattern = "#^" . $pattern . "$#";

        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => $pattern,
            'handler' => $handler,
        ];
    }

    public function get(string $pattern, callable|array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }
    public function post(string $pattern, callable|array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }
    public function put(string $pattern, callable|array $handler): void
    {
        $this->add('PUT', $pattern, $handler);
    }
    public function patch(string $pattern, callable|array $handler): void
    {
        $this->add('PATCH', $pattern, $handler);
    }
    public function delete(string $pattern, callable|array $handler): void
    {
        $this->add('DELETE', $pattern, $handler);
    }

    public function dispatch(string $method, string $uri): void
    {
        if (!empty($this->projectRoot) && strpos($uri, $this->projectRoot) === 0) {
            $uri = substr($uri, strlen($this->projectRoot));
        }
        foreach ($this->routes as $route) {
            if ($route['method'] !== strtoupper($method)) continue;

            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);

                $handler = $route['handler'];

                if (is_array($handler)) {
                    [$class, $func] = $handler;
                    $controller = new $class();
                    call_user_func_array([$controller, $func], $params);
                } else {
                    call_user_func_array($handler, $params);
                }
                return;
            }
        }

        header("x-msg: The page you are looking for could not be found. It may have been removed, had its name changed, or is temporarily unavailable.");
        errorPage(404);
    }
}
