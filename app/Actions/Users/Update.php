<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Repositories\UserRepository;

class Update
{
    public static function execute(int $id, array $data, bool $partial = false): array
    {
        $repository = new UserRepository();
        $existing = $repository->findById($id);

        if ($existing === null) {
            throw new NotFoundException(getMessage('users_not_found'));
        }

        if ($partial) {
            $fields = array_intersect_key($data, array_flip(['name', 'email', 'password']));
        } else {
            $fields = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];

            if (array_key_exists('password', $data) && $data['password'] !== null && $data['password'] !== '') {
                $fields['password'] = $data['password'];
            }
        }

        if (isset($fields['email']) && $repository->emailExists($fields['email'], $id)) {
            throw new ConflictException(getMessage('email_already_exists'));
        }

        if (isset($fields['password'])) {
            $fields['password'] = password_hash((string) $fields['password'], PASSWORD_DEFAULT);
        }

        $user = $repository->update($id, $fields);

        return $user->toPublicArray();
    }
}
