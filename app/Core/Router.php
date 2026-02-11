<?php 

namespace App\Core;

class Router
{
    private array $routes = [];
    private $notFoundHandler;

    public function get(string $path, callable|array $action): void
    {
        $this->routes['GET'][$path] = $action;
    }

    public function post(string $path, callable|array $action): void
    {
        $this->routes['POST'][$path] = $action;
    }

    public function setNotFound(callable $action): void
    {
        $this->notFoundHandler = $action;
    }

    public function run(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
        
        if (strpos($uri, '/public') === false && strpos($scriptDir, '/public') !== false) {
            $scriptDir = dirname($scriptDir);
        }
        
        if (strpos($uri, $scriptDir) === 0) {
            $uri = substr($uri, strlen($scriptDir));
        }
        
        if ($uri === '' || $uri === false) {
            $uri = '/';
        }
        if ($uri !== '/' && substr($uri, -1) === '/') {
            $uri = substr($uri, 0, -1);
        }

        $method = $_SERVER['REQUEST_METHOD'];

        if (isset($this->routes[$method][$uri])) {
            $action = $this->routes[$method][$uri];
            if (is_callable($action)) {
                call_user_func($action);
            } 
        } else {
            if ($this->notFoundHandler) {
                call_user_func($this->notFoundHandler);
            } else {
                http_response_code(404);
                echo "<h1>404 Not Found</h1>";
                echo "<p>Router searched route : <strong>" . htmlspecialchars($uri) . "</strong></p>";
                echo "<p>But it doesn't exists in routes.php.</p>";
            }
        }
    }
}