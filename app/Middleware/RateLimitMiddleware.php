<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Services\RateLimiter;

class RateLimitMiddleware
{
    public function __construct(mixed $app = null)
    {
        unset($app);
    }

    public function before(array &$params): void
    {
        if (app_config('env') === 'testing') {
            return;
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        (new RateLimiter())->hit('ip:' . $ip . ':' . $path);
    }
}
