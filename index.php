<?php
/**
 * Front Controller - single entry point of the application
 * Handles every request and dispatches it based on the URL
 */

// Start the session
session_start();

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Project constants
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('LIB_PATH', BASE_PATH . '/lib');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('VIEWS_PATH', APP_PATH . '/views');

// Composer dependencies (mongodb/mongodb)
if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require_once BASE_PATH . '/vendor/autoload.php';
}

// Load the database configuration
require_once CONFIG_PATH . '/db_connection.php';

// Simple autoloader for controllers and models
spl_autoload_register(function ($class_name) {
    $directories = [
        APP_PATH . '/controllers/',
        APP_PATH . '/models/',
    ];

    foreach ($directories as $directory) {
        $file = $directory . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load business services
require_once LIB_PATH . '/validation_service.php';
require_once LIB_PATH . '/image_processor.php';

// Simple router - parse the URL to pick the controller and action
// Only the path matters: the query string (e.g. ?id=...) is read through $_GET
$request_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$base_path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

// Remove the base path (when the app lives in a subdirectory) from the start of the URI
if ($base_path !== '' && strpos($request_path, $base_path) === 0) {
    $request_path = substr($request_path, strlen($base_path));
}
$path = trim($request_path, '/');

// Split the route into segments
$segments = explode('/', $path);

// Resolve controller and action
$controller_name = !empty($segments[0]) ? ucfirst($segments[0]) . 'Controller' : 'GalleryController';
$action = !empty($segments[1]) ? $segments[1] : 'index';

// Empty route: use the default controller
if (empty($path) || $path === 'index.php') {
    $controller_name = 'GalleryController';
    $action = 'index';
}

// Check that the controller exists (only plain names reach the autoloader)
if (!preg_match('/^[A-Za-z]+Controller$/', $controller_name) || !class_exists($controller_name)) {
    // Controller not found, show the home page
    $controller_name = 'GalleryController';
    $action = 'index';
}

// Instantiate the controller and run the action
try {
    $controller = new $controller_name();

    // Only public action methods can be called from a URL (no magic methods, no private helpers)
    if (strpos($action, '__') !== 0 && is_callable([$controller, $action])) {
        $controller->$action();
    } else {
        // Method not found, fall back to index
        $controller->index();
    }
} catch (Exception $e) {
    // Error handling
    http_response_code(500);
    echo "Error: " . $e->getMessage();
}
