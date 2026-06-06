<?php
/**
 * Public entry point
 * Bootstraps the application and dispatches routes.
 */

require_once __DIR__ . '/bootstrap.php';

$path = getRequestPath();
$request_method = $_SERVER['REQUEST_METHOD'];

sendResponseHeaders($path);

$routes = [
    'GET' => [
        '/api/lgas' => 'api/lgas.php',
        '/api/projects' => 'api/projects.php',
        '/api/photos' => 'api/photos.php',
        '/' => 'pages/index.php',
    ],
    'POST' => [
        '/api/photos/upload' => 'api/photos.php',
        '/api/check-db' => 'api/check_db.php',
    ],
];

if (!dispatchRoute($routes, $path, $request_method)) {
    sendNotFound();
}
