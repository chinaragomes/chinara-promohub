<?php
// Main Entry Point
use App\Core\Database;
use App\Core\Router;

require_once __DIR__ . '/../vendor/autoload.php';

// Load Environment Variables if .env exists
if (file_exists(__DIR__ . '/../.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
    $dotenv->load();
}

// Config
if (file_exists(__DIR__ . '/../config/config.php')) {
    require_once __DIR__ . '/../config/config.php';
}
require_once __DIR__ . '/../app/core/Helpers.php';
require_once __DIR__ . '/../app/core/Database.php';

// Error Handling
error_reporting(E_ALL);
ini_set('display_errors', env('APP_DEBUG', false) ? 1 : 0);

// Session Start
if (session_status() === PHP_SESSION_NONE) {
    // Secure Session settings
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

// Routing
$router = require_once __DIR__ . '/../routes/web.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Handle subfolder installation if necessary (e.g. localhost/promohub)
$script = dirname($_SERVER['SCRIPT_NAME']);
if ($script !== '/' && strpos($uri, $script) === 0) {
    $uri = substr($uri, strlen($script));
}
if ($uri === '') {
    $uri = '/';
}

try {
    $router->dispatch($uri, $method);
}
catch (Exception $e) {
    http_response_code(500);
    if (env('APP_DEBUG')) {
        echo "<h1>Error: " . $e->getMessage() . "</h1>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
    else {
        echo "<h1>Internal Server Error</h1>";
    }
}
