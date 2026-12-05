<?php

declare(strict_types=1);

namespace App\Exceptions;

use Throwable;

class UnauthorizedException extends HttpException
{
    public function __construct(string $message = 'Unauthorized.', mixed $errors = [], ?Throwable $previous = null)
    {
        parent::__construct($message, 401, $errors, $previous);
    }
}
