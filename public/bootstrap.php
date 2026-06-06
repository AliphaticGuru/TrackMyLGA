<?php
/**
 * Application Bootstrap
 * Centralizes configuration, autoloading, session startup, and routing helpers.
 */

require_once __DIR__ . '/../config/config.php';

error_reporting(E_ALL);
ini_set('display_errors', defined('APP_DEBUG') && APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');

spl_autoload_register(function ($class) {
    $file = __DIR__ . '/../src/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

AppSession::start();
$db = Database::getInstance();

function getRequestPath(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    return str_replace('/public', '', $path);
}

function isApiRequest(string $path): bool
{
    return strpos($path, '/api/') === 0;
}

function sendResponseHeaders(string $path): void
{
    if (isApiRequest($path)) {
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type');

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    } else {
        header('Content-Type: text/html; charset=utf-8');
    }
}

function dispatchRoute(array $routes, string $path, string $request_method): bool
{
    foreach ($routes[$request_method] ?? [] as $route => $file) {
        if ($route === $path || ($route !== '/' && strpos($path, $route) === 0)) {
            require_once __DIR__ . '/' . $file;
            return true;
        }
    }
    return false;
}

function sendNotFound(): void
{
    http_response_code(404);
    if (isApiRequest(getRequestPath())) {
        echo json_encode(['error' => 'Not found']);
    } else {
        echo '<h1>404 Not Found</h1>';
    }
}
