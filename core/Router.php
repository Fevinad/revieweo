<?php
class Router {
    private array $routes = [];

    public function add(string $method, string $path, array $handler): void {
        $this->routes[] = compact('method', 'path', 'handler');
    }

    public function dispatch(string $method, string $uri): void {
        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $uri) {
                [$controller, $action] = $route['handler'];
                $ctrl = new $controller();
                $ctrl->$action();
                return;
            }
        }
        http_response_code(404);
        echo "404 - Page non trouvée";
    }
}
