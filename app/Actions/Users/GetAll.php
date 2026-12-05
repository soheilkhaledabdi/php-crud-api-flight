<?php

declare(strict_types=1);

namespace App\Actions\Users;

use App\Repositories\UserRepository;

class GetAll
{
    public static function execute(int $page = 1, int $perPage = 15, ?string $search = null): array
    {
        return (new UserRepository())->findAll($page, $perPage, $search);
    }
}
