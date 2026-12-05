<?php

declare(strict_types=1);

use App\Actions\Users\Create;
use App\Controllers\UserController;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Repositories\UserRepository;
use Flight;

it('returns an existing user through the controller', function (): void {
    $created = Create::execute([
        'name' => 'Controller Test',
        'email' => 'controller@example.com',
    ]);

    $controller = new UserController();
    $controller->show((string) $created['id']);

    $response = $this->decodeFlightResponse();

    expect(Flight::response()->status())
        ->toBe(200)
        ->and($response['status'])->toBeTrue()
        ->and($response['data']['id'])->toBe($created['id'])
        ->and($response['data']['name'])->toBe('Controller Test');
});

it('returns 404 when user does not exist', function (): void {
    $controller = new UserController();

    expect(fn () => $controller->show('999999'))
        ->toThrow(NotFoundException::class);
});

it('returns paginated users through the controller', function (): void {
    Create::execute([
        'name' => 'First User',
        'email' => 'first@example.com',
    ]);
    Create::execute([
        'name' => 'Second User',
        'email' => 'second@example.com',
    ]);

    Flight::request()->query->setData(['page' => 1, 'per_page' => 10]);

    $controller = new UserController();
    $controller->index();

    $response = $this->decodeFlightResponse();

    expect(Flight::response()->status())
        ->toBe(200)
        ->and($response['status'])->toBeTrue()
        ->and($response['data'])->toHaveCount(2)
        ->and($response['meta']['total'])->toBe(2);
});

it('creates a user through the controller', function (): void {
    Flight::request()->data->setData([
        'name' => 'New API User',
        'email' => 'newapi@example.com',
        'password' => 'secret123',
    ]);

    $controller = new UserController();
    $controller->store();

    $response = $this->decodeFlightResponse();
    $user = (new UserRepository())->findByEmail('newapi@example.com');

    expect(Flight::response()->status())
        ->toBe(201)
        ->and($response['status'])->toBeTrue()
        ->and($response['data']['email'])->toBe('newapi@example.com')
        ->and($user)->not->toBeNull();
});

it('returns validation error when creating a user with invalid input', function (): void {
    Flight::request()->data->setData([
        'name' => '',
        'email' => 'not-an-email',
    ]);

    $controller = new UserController();

    expect(fn () => $controller->store())
        ->toThrow(ValidationException::class);
});

it('updates a user through the controller', function (): void {
    $created = Create::execute([
        'name' => 'Before Update',
        'email' => 'before@example.com',
    ]);

    Flight::request()->data->setData([
        'name' => 'After Update',
        'email' => 'after@example.com',
    ]);

    $controller = new UserController();
    $controller->update((string) $created['id']);

    $response = $this->decodeFlightResponse();
    $user = (new UserRepository())->findById((int) $created['id']);

    expect(Flight::response()->status())
        ->toBe(200)
        ->and($response['status'])->toBeTrue()
        ->and($user?->name)->toBe('After Update')
        ->and($user?->email)->toBe('after@example.com');
});

it('patches a user through the controller', function (): void {
    $created = Create::execute([
        'name' => 'Before Patch',
        'email' => 'before-patch@example.com',
    ]);

    Flight::request()->data->setData([
        'name' => 'After Patch',
    ]);

    $controller = new UserController();
    $controller->patch((string) $created['id']);

    $response = $this->decodeFlightResponse();

    expect(Flight::response()->status())
        ->toBe(200)
        ->and($response['data']['name'])->toBe('After Patch')
        ->and($response['data']['email'])->toBe('before-patch@example.com');
});

it('deletes a user through the controller', function (): void {
    $created = Create::execute([
        'name' => 'Delete Controller',
        'email' => 'delete-controller@example.com',
    ]);

    $controller = new UserController();
    $controller->delete((string) $created['id']);

    $response = $this->decodeFlightResponse();

    expect(Flight::response()->status())
        ->toBe(200)
        ->and($response['status'])->toBeTrue()
        ->and(fn () => (new UserRepository())->findById((int) $created['id']))
        ->not->toThrow(Exception::class);

    expect((new UserRepository())->findById((int) $created['id']))->toBeNull();
});
