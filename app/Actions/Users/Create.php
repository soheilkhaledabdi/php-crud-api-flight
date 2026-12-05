<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Exceptions\ConflictException;
use App\Repositories\UserRepository;

class Create
{
    public static function execute(array $data): array
    {
        $repository = new UserRepository();

        if ($repository->emailExists($data['email'])) {
            throw new ConflictException(getMessage('email_already_exists'));
        }

        $passwordHash = isset($data['password'])
            ? password_hash((string) $data['password'], PASSWORD_DEFAULT)
            : null;

        $user = $repository->create(
            name: $data['name'],
            email: $data['email'],
            passwordHash: $passwordHash,
        );

        return $user->toPublicArray();
    }
}
