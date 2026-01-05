<?php
/**
 * Main Application Entry Point
 * 
 * Initializes the application and routes requests
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
// Disable opcache for dev to ensure latest code
if (function_exists('opcache_reset')) {
	opcache_reset();
}
ini_set('opcache.enable', 0);
ini_set('opcache.enable_cli', 0);

// Load configuration
require_once dirname(__DIR__) . '/config/database.php';

// Load core classes
require_once dirname(__DIR__) . '/app/core/Database.php';
require_once dirname(__DIR__) . '/app/core/Session.php';
require_once dirname(__DIR__) . '/app/core/Router.php';
require_once dirname(__DIR__) . '/app/core/Controller.php';
require_once dirname(__DIR__) . '/app/core/Model.php';
require_once dirname(__DIR__) . '/app/core/Auth.php';
require_once dirname(__DIR__) . '/app/core/CSRF.php';
require_once dirname(__DIR__) . '/app/core/Validator.php';

// Load models
require_once dirname(__DIR__) . '/app/models/User.php';
require_once dirname(__DIR__) . '/app/models/Leave.php';
require_once dirname(__DIR__) . '/app/models/LeaveType.php';
require_once dirname(__DIR__) . '/app/models/LeaveBalance.php';

// Initialize session
Session::init();

// Create router and dispatch
$router = new Router();
$router->dispatch();
