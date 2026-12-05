<?php

declare(strict_types=1);

return [
    'host' => env('DB_HOST', 'localhost'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_NAME', 'flight_api'),
    'username' => env('DB_USER', 'flight'),
    'password' => env('DB_PASSWORD', 'secret'),
    'charset' => env('DB_CHARSET', 'utf8mb4'),
];
