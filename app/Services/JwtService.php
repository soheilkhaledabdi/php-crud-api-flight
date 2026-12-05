<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\UnauthorizedException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;

class JwtService
{
    public function issue(array $claims): string
    {
        $now = time();
        $ttl = (int) app_config('jwt_ttl', 3600);
        $secret = (string) app_config('jwt_secret');

        $payload = array_merge($claims, [
            'iat' => $now,
            'exp' => $now + $ttl,
        ]);

        return JWT::encode($payload, $secret, 'HS256');
    }

    public function decode(string $token): array
    {
        try {
            $secret = (string) app_config('jwt_secret');
            $decoded = JWT::decode($token, new Key($secret, 'HS256'));

            /** @var array<string, mixed> $claims */
            $claims = json_decode(json_encode($decoded, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);

            return $claims;
        } catch (Throwable $exception) {
            throw new UnauthorizedException(getMessage('token_invalid'), [], $exception);
        }
    }
}
