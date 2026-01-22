<?php

namespace App\Core;

class Router {
    protected $routes = [];

    public function get($uri, $callback) {
        $this->routes['GET'][$this->normalizeUri($uri)] = $callback;
    }

    public function post($uri, $callback) {
        $this->routes['POST'][$this->normalizeUri($uri)] = $callback;
    }

    protected function normalizeUri($uri) {
        return trim($uri, '/');
    }

    public function dispatch() {
        $uri = $_GET['url'] ?? '';
        
        // Fallback to REQUEST_URI if url param is empty (Nginx support)
        if (empty($uri)) {
            $requestUri = $_SERVER['REQUEST_URI'];
            $scriptName = $_SERVER['SCRIPT_NAME'];
            
            // Should strip query string
            if (false !== $pos = strpos($requestUri, '?')) {
                $requestUri = substr($requestUri, 0, $pos);
            }
            $requestUri = rawurldecode($requestUri);
            
            // Strip BASE_URL from URI
            if (defined('BASE_URL') && BASE_URL !== '' && strpos($requestUri, BASE_URL) === 0) {
                $requestUri = substr($requestUri, strlen(BASE_URL));
            }
            $uri = $requestUri;
        }

        $uri = $this->normalizeUri($uri);
        
        // Fix for subfolder 'public' being part of the URI but not the route
        if (strpos($uri, 'public/') === 0) {
            $uri = substr($uri, 7);
        } elseif ($uri === 'public') {
            $uri = '';
        }

        $method = $_SERVER['REQUEST_METHOD'];

        if (isset($this->routes[$method][$uri])) {
            $callback = $this->routes[$method][$uri];

            if (is_array($callback)) {
                $controllerName = $callback[0];
                $action = $callback[1];

                $controller = new $controllerName();
                $controller->$action();
            } else {
                call_user_func($callback);
            }
        } else {
            // Handle 404
            http_response_code(404);
            echo "<div style='text-align:center; padding:50px; font-family:sans-serif;'>";
            echo "<h1>404 Not Found</h1>";
            echo "<p>A página que você procura não existe.</p>";
            echo "<small style='color:#ccc'>Debug: Route '$uri' not found for method '$method'</small>";
            echo "</div>";
        }
    }
}
