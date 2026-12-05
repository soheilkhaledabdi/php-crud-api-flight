<?php

declare(strict_types=1);

namespace App\Middleware;

class CorsMiddleware
{
    public function __construct(mixed $app = null)
    {
        unset($app);
    }

    public function before(array &$params): void
    {
        $allowed = (string) app_config('cors_allowed_origins', '*');
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '*';
        $allowOrigin = $allowed === '*'
            ? '*'
            : (in_array($origin, array_map('trim', explode(',', $allowed)), true) ? $origin : '');

        if ($allowOrigin !== '') {
            header('Access-Control-Allow-Origin: ' . $allowOrigin);
        }

        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Request-Id');
        header('Access-Control-Expose-Headers: X-Request-Id');
    }
}
