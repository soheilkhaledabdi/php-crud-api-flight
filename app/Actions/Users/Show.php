<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Exceptions\NotFoundException;
use App\Repositories\UserRepository;

class Show
{
    public static function execute(int $id): array
    {
        $user = (new UserRepository())->findById($id);

        if ($user === null) {
            throw new NotFoundException(getMessage('users_not_found'));
        }

        return $user->toPublicArray();
    }
}
