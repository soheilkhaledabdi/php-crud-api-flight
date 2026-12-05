<?php

declare(strict_types=1);

namespace App\Actions\Auth;

use App\Exceptions\UnauthorizedException;
use App\Repositories\UserRepository;
use App\Services\JwtService;

class Login
{
    public static function execute(string $email, string $password): array
    {
        $user = (new UserRepository())->findByEmail($email);

        if ($user === null || $user->password === null || ! password_verify($password, $user->password)) {
            throw new UnauthorizedException(getMessage('login_failed'));
        }

        $token = (new JwtService())->issue([
            'sub' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
        ]);

        return [
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => (int) app_config('jwt_ttl', 3600),
            'user' => $user->toPublicArray(),
        ];
    }
}
