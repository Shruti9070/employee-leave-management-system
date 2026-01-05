<?php
/**
 * Base Controller Class
 * 
 * Parent class for all controllers
 */

class Controller {
    protected $db;
    protected $view;

    public function __construct() {
        $this->db = Database::getInstance();
        Session::init();
    }

    /**
     * Load and render view
     */
    protected function view($viewName, $data = []) {
        // Views live in the project-level \views directory, not under \app
        $viewPath = dirname(__DIR__, 2) . '/views/' . str_replace('.', '/', $viewName) . '.php';
        
        if (!file_exists($viewPath)) {
            die('View not found: ' . $viewName);
        }

        extract($data);
        require_once $viewPath;
    }

    /**
     * Redirect to another page
     */
    protected function redirect($path = '') {
        header('Location: ' . APP_URL . '/' . $path);
        exit;
    }

    /**
     * Check if user is authenticated
     */
    protected function requireAuth() {
        if (!Session::isLoggedIn()) {
            Session::flash('error', 'Please login to continue');
            $this->redirect('auth/login');
        }
    }

    /**
     * Check if user has required role
     */
    protected function requireRole($role) {
        $this->requireAuth();
        if (!Session::hasRole($role)) {
            http_response_code(403);
            die('Access denied');
        }
    }

    /**
     * JSON response
     */
    protected function json($data, $statusCode = 200) {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }

    /**
     * Get request data (POST/GET)
     */
    protected function getInput($key = null, $default = null) {
        $input = array_merge($_GET, $_POST);
        
        if ($key === null) {
            return $input;
        }
        
        return $input[$key] ?? $default;
    }

    /**
     * Check if request is POST
     */
    protected function isPost() {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /**
     * Check if request is AJAX
     */
    protected function isAjax() {
        return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
               strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }
}
