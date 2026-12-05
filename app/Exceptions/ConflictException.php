<?php

declare(strict_types=1);

namespace App\Exceptions;

use Throwable;

class ConflictException extends HttpException
{
    public function __construct(string $message = 'Conflict.', mixed $errors = [], ?Throwable $previous = null)
    {
        parent::__construct($message, 409, $errors, $previous);
    }
}
