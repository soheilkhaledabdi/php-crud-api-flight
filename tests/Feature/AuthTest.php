<?php

declare(strict_types=1);

use App\Actions\Auth\Login;
use App\Actions\Users\Create;
use App\Controllers\AuthController;
use App\Exceptions\UnauthorizedException;
use App\Exceptions\ValidationException;
use Flight;

it('logs in with valid credentials', function (): void {
    Create::execute([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    $result = Login::execute('admin@example.com', 'password');

    expect($result)
        ->toHaveKeys(['token', 'token_type', 'expires_in', 'user'])
        ->and($result['token_type'])->toBe('Bearer')
        ->and($result['user']['email'])->toBe('admin@example.com');
});

it('rejects invalid credentials', function (): void {
    Create::execute([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => 'password',
    ]);

    Login::execute('admin@example.com', 'wrong-password');
})->throws(UnauthorizedException::class);

it('validates login payload through controller', function (): void {
    Flight::request()->data->setData([
        'email' => 'not-an-email',
        'password' => '',
    ]);

    $controller = new AuthController();

    expect(fn () => $controller->login())
        ->toThrow(ValidationException::class);
});

it('returns a token through the auth controller', function (): void {
    Create::execute([
        'name' => 'Admin User',
        'email' => 'login@example.com',
        'password' => 'password',
    ]);

    Flight::request()->data->setData([
        'email' => 'login@example.com',
        'password' => 'password',
    ]);

    $controller = new AuthController();
    $controller->login();

    $response = $this->decodeFlightResponse();

    expect(Flight::response()->status())
        ->toBe(200)
        ->and($response['status'])->toBeTrue()
        ->and($response['data']['token'])->toBeString();
});
