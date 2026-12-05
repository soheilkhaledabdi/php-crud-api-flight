<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

return [
    'paths' => [
        'migrations' => 'database/migrations',
        'seeds' => 'database/seeds',
    ],
    'environments' => [
        'default_migration_table' => 'phinxlog',
        'default_environment' => 'development',
        'development' => [
            'adapter' => 'mysql',
            'host' => env('DB_HOST', '127.0.0.1'),
            'name' => env('DB_NAME', 'flight_api'),
            'user' => env('DB_USER', 'flight'),
            'pass' => env('DB_PASSWORD', 'secret'),
            'port' => env('DB_PORT', '3306'),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
        ],
        'testing' => [
            'adapter' => 'mysql',
            'host' => env('DB_HOST', '127.0.0.1'),
            'name' => env('DB_TEST_NAME', env('DB_NAME', 'flight_api_test')),
            'user' => env('DB_USER', 'flight'),
            'pass' => env('DB_PASSWORD', 'secret'),
            'port' => env('DB_PORT', '3306'),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
        ],
    ],
];
