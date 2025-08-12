<?php

class Router
{
    private $routes = [];
    private $currentUri;
    private $method;
    
    public function __construct()
    {
        $this->currentUri = $this->getUri();
        $this->method = $_SERVER['REQUEST_METHOD'];
    }
    
    public function get($uri, $callback)
    {
        $this->addRoute('GET', $uri, $callback);
    }
    
    public function post($uri, $callback)
    {
        $this->addRoute('POST', $uri, $callback);
    }
    
    public function put($uri, $callback)
    {
        $this->addRoute('PUT', $uri, $callback);
    }
    
    public function delete($uri, $callback)
    {
        $this->addRoute('DELETE', $uri, $callback);
    }
    
    private function addRoute($method, $uri, $callback)
    {
        $uri = trim($uri, '/');
        $this->routes[$method][$uri] = $callback;
    }
    
    public function resolve()
    {
        $uri = trim($this->currentUri, '/');
        
        if (isset($this->routes[$this->method][$uri])) {
            return $this->callCallback($this->routes[$this->method][$uri]);
        }
        
        // بررسی روت‌های پارامتری
        foreach ($this->routes[$this->method] ?? [] as $routeUri => $callback) {
            if ($this->matchParametricRoute($routeUri, $uri)) {
                return $this->callCallback($callback, $this->extractParameters($routeUri, $uri));
            }
        }
        
        $this->handleNotFound();
    }
    
    private function matchParametricRoute($routeUri, $currentUri)
    {
        $routeParts = explode('/', $routeUri);
        $currentParts = explode('/', $currentUri);
        
        if (count($routeParts) !== count($currentParts)) {
            return false;
        }
        
        for ($i = 0; $i < count($routeParts); $i++) {
            if ($routeParts[$i] !== $currentParts[$i] && !$this->isParameter($routeParts[$i])) {
                return false;
            }
        }
        
        return true;
    }
    
    private function extractParameters($routeUri, $currentUri)
    {
        $routeParts = explode('/', $routeUri);
        $currentParts = explode('/', $currentUri);
        $parameters = [];
        
        for ($i = 0; $i < count($routeParts); $i++) {
            if ($this->isParameter($routeParts[$i])) {
                $paramName = trim($routeParts[$i], '{}');
                $parameters[$paramName] = $currentParts[$i];
            }
        }
        
        return $parameters;
    }
    
    private function isParameter($segment)
    {
        return strpos($segment, '{') === 0 && strpos($segment, '}') === strlen($segment) - 1;
    }
    
    private function callCallback($callback, $parameters = [])
    {
        if (is_string($callback)) {
            $parts = explode('@', $callback);
            $controller = $parts[0];
            $method = $parts[1] ?? 'index';
            
            $controllerFile = "controllers/{$controller}.php";
            
            if (file_exists($controllerFile)) {
                require_once $controllerFile;
                
                if (class_exists($controller)) {
                    $instance = new $controller();
                    
                    if (method_exists($instance, $method)) {
                        return call_user_func_array([$instance, $method], $parameters);
                    }
                }
            }
            
            throw new Exception("کنترلر یا متد یافت نشد: {$callback}");
        }
        
        if (is_callable($callback)) {
            return call_user_func_array($callback, $parameters);
        }
        
        throw new Exception("Callback نامعتبر");
    }
    
    private function getUri()
    {
        $uri = $_SERVER['REQUEST_URI'];
        
        if (strpos($uri, '?') !== false) {
            $uri = substr($uri, 0, strpos($uri, '?'));
        }
        
        return $uri;
    }
    
    private function handleNotFound()
    {
        http_response_code(404);
        
        if (file_exists('views/errors/404.php')) {
            require_once 'views/errors/404.php';
        } else {
            echo "صفحه یافت نشد - 404";
        }
        
        exit;
    }
}