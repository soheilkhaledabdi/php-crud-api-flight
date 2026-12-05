<?php

declare(strict_types=1);

use App\Actions\Users\Create;
use App\Actions\Users\Delete;
use App\Actions\Users\GetAll;
use App\Actions\Users\Show;
use App\Actions\Users\Update;
use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Models\User;
use App\Repositories\UserRepository;

it('creates a user', function (): void {
    $created = Create::execute([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'secret123',
    ]);

    expect($created)
        ->toHaveKey('id')
        ->and($created['name'])->toBe('Test User')
        ->and($created['email'])->toBe('test@example.com');

    $user = (new UserRepository())->findById((int) $created['id']);

    expect($user)->toBeInstanceOf(User::class)
        ->and($user?->email)->toBe('test@example.com');
});

it('retrieves an existing user', function (): void {
    $created = Create::execute([
        'name' => 'Qasim Test',
        'email' => 'qasim@example.com',
    ]);

    $user = Show::execute((int) $created['id']);

    expect($user['id'])->toBe($created['id'])
        ->and($user['name'])->toBe('Qasim Test')
        ->and($user['email'])->toBe('qasim@example.com');
});

it('throws when user does not exist', function (): void {
    Show::execute(999999);
})->throws(NotFoundException::class);

it('updates an existing user', function (): void {
    $created = Create::execute([
        'name' => 'Old Name',
        'email' => 'old@example.com',
    ]);

    $updated = Update::execute((int) $created['id'], [
        'name' => 'New Name',
        'email' => 'new@example.com',
    ]);

    expect($updated['name'])->toBe('New Name')
        ->and($updated['email'])->toBe('new@example.com');
});

it('partially updates a user', function (): void {
    $created = Create::execute([
        'name' => 'Patch Me',
        'email' => 'patch@example.com',
    ]);

    $updated = Update::execute((int) $created['id'], [
        'name' => 'Patched',
    ], true);

    expect($updated['name'])->toBe('Patched')
        ->and($updated['email'])->toBe('patch@example.com');
});

it('deletes an existing user', function (): void {
    $created = Create::execute([
        'name' => 'Delete Me',
        'email' => 'delete@example.com',
    ]);

    Delete::execute((int) $created['id']);

    expect(fn () => Show::execute((int) $created['id']))
        ->toThrow(NotFoundException::class);
});

it('rejects duplicate email addresses', function (): void {
    Create::execute([
        'name' => 'First User',
        'email' => 'duplicate@example.com',
    ]);

    Create::execute([
        'name' => 'Second User',
        'email' => 'duplicate@example.com',
    ]);
})->throws(ConflictException::class);

it('paginates and searches users', function (): void {
    Create::execute(['name' => 'Ada Lovelace', 'email' => 'ada@example.com']);
    Create::execute(['name' => 'Alan Turing', 'email' => 'alan@example.com']);
    Create::execute(['name' => 'Grace Hopper', 'email' => 'grace@example.com']);

    $page = GetAll::execute(1, 2, 'a');

    expect($page['meta']['per_page'])->toBe(2)
        ->and($page['meta']['total'])->toBeGreaterThanOrEqual(2)
        ->and($page['data'])->toBeArray();
});
