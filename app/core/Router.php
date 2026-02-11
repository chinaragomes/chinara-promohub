<?php

namespace App\Core;

class Router
{
    protected $routes = [];

    public function get($uri, $controller)
    {
        $this->routes['GET'][$uri] = $controller;
    }

    public function post($uri, $controller)
    {
        $this->routes['POST'][$uri] = $controller;
    }

    public function dispatch($uri, $method)
    {
        // Remove query string
        $uri = explode('?', $uri)[0];
        // Remove trailing slash except for root
        if ($uri !== '/') {
            $uri = rtrim($uri, '/');
        }

        // Check for direct match
        if (isset($this->routes[$method][$uri])) {
            return $this->callAction($this->routes[$method][$uri]);
        }

        // Check for dynamic routes (e.g., /promo/:slug)
        foreach ($this->routes[$method] as $routeUri => $controller) {
            if (strpos($routeUri, ':') !== false) {
                $pattern = preg_replace('/:[a-zA-Z0-9_]+/', '([a-zA-Z0-9_\-]+)', $routeUri);
                if (preg_match("#^$pattern$#", $uri, $matches)) {
                    array_shift($matches); // Remove full match
                    return $this->callAction($controller, $matches);
                }
            }
        }

        // 404
        http_response_code(404);
        echo "404 Not Found";
        exit;
    }

    protected function callAction($controllerAction, $params = [])
    {
        if (is_callable($controllerAction)) {
            return call_user_func_array($controllerAction, $params);
        }

        // Example: 'PageController@index'
        list($controller, $action) = explode('@', $controllerAction);
        $controller = "App\\Controllers\\{$controller}";

        if (!class_exists($controller)) {
            throw new \Exception("Controller $controller not found");
        }

        $controllerInstance = new $controller();

        if (!method_exists($controllerInstance, $action)) {
            throw new \Exception("Action $action not found in controller $controller");
        }

        return call_user_func_array([$controllerInstance, $action], $params);
    }
}
