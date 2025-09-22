<?php
declare(strict_types=1);

namespace App\Controllers;

final class HomeController
{
    /** @var array */
    private $c;

    public function __construct(array $container = [])
    {
        $this->c = $container;
    }

    public function index(): void
    {
        header('Content-Type: application/json');
        echo json_encode([
            'ok' => true,
            'message' => 'Hello from PHP AutoPaymail skeleton!',
            'env' => [
                'APP_ENV' => $_ENV['APP_ENV'] ?? null,
                'APP_DEBUG' => $_ENV['APP_DEBUG'] ?? null,
            ],
        ]);
    }
}