<?php
declare(strict_types=1);

use Dotenv\Dotenv;

$root = dirname(__DIR__);

// Load .env if present
if (file_exists($root . '/.env')) {
    $dotenv = Dotenv::createImmutable($root);
    $dotenv->safeLoad();
}

// Create PDO (optional). If DB not configured, leave null.
$pdo = null;
if (!empty($_ENV['DB_HOST']) && !empty($_ENV['DB_NAME'])) {
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $_ENV['DB_HOST'],
        $_ENV['DB_NAME']
    );
    $user = $_ENV['DB_USER'] ?? 'root';
    $pass = $_ENV['DB_PASS'] ?? '';
    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (Throwable $e) {
        // In APP_DEBUG, show error; otherwise log it
        if (($_ENV['APP_DEBUG'] ?? 'false') === 'true') {
            error_log('DB connection failed: ' . $e->getMessage());
        }
    }
}

// very naive DI container (array)
return [
    'root' => $root,
    'db' => $pdo,
];