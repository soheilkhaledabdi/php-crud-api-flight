<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Exceptions\NotFoundException;
use App\Repositories\UserRepository;

class Delete
{
    public static function execute(int $id): void
    {
        $deleted = (new UserRepository())->delete($id);

        if (! $deleted) {
            throw new NotFoundException(getMessage('users_not_found'));
        }
    }
}
