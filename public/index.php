<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

/** @var array $container */
$container = require __DIR__ . '/../src/bootstrap.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

// very tiny router for demo
switch ($path) {
    case '/':
    case '/hello':
        (new App\Controllers\HomeController($container))->index();
        break;

    default:
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'error' => 'Not Found', 'path' => $path]);
}