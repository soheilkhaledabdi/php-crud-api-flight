<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Exceptions\UnauthorizedException;
use App\Services\JwtService;
use Flight;

class AuthMiddleware
{
    public function __construct(mixed $app = null)
    {
        unset($app);
    }

    public function before(array &$params): void
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if ($header === '' && function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            $header = $headers['Authorization'] ?? $headers['authorization'] ?? '';
        }

        if (! preg_match('/^Bearer\s+(\S+)$/i', $header, $matches)) {
            throw new UnauthorizedException(getMessage('unauthorized'));
        }

        $claims = (new JwtService())->decode($matches[1]);
        Flight::set('auth_user', $claims);
    }
}
