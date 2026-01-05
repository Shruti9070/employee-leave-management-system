<?php
/**
 * Router Class
 * 
 * Handles URL routing to appropriate controllers and actions
 */

class Router {
    private $controller = 'AuthController';
    private $action = 'login';
    private $params = [];
    private $routes = [];

    public function __construct() {
        $this->parseUrl();
    }

    /**
     * Parse URL and extract controller, action, and parameters
     */
    private function parseUrl() {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);

            // Set controller
            if (!empty($url[0])) {
                $controllerName = ucwords($url[0]) . 'Controller';
                $controllerPath = dirname(__DIR__) . '/controllers/' . $controllerName . '.php';
                
                if (file_exists($controllerPath)) {
                    $this->controller = $controllerName;
                    unset($url[0]);
                }
            }

            // Set action
            if (!empty($url[1])) {
                $this->action = $url[1];
                unset($url[1]);
            }

            // Set parameters
            $this->params = array_values($url);
        }
    }

    /**
     * Load controller and execute action
     */
    public function dispatch() {
        $controllerPath = dirname(__DIR__) . '/controllers/' . $this->controller . '.php';
        
        if (!file_exists($controllerPath)) {
            http_response_code(404);
            die('Controller not found: ' . $this->controller);
        }

        require_once $controllerPath;
        
        $controller = new $this->controller();
        
        if (!method_exists($controller, $this->action)) {
            http_response_code(404);
            die('Action not found: ' . $this->action);
        }

        call_user_func_array([$controller, $this->action], $this->params);
    }

    /**
     * Get current controller
     */
    public function getController() {
        return $this->controller;
    }

    /**
     * Get current action
     */
    public function getAction() {
        return $this->action;
    }

    /**
     * Get current parameters
     */
    public function getParams() {
        return $this->params;
    }
}
