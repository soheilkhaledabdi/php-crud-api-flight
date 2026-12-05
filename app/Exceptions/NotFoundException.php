<?php

declare(strict_types=1);

namespace App\Exceptions;

use Throwable;

class NotFoundException extends HttpException
{
    public function __construct(string $message = 'Resource not found.', mixed $errors = [], ?Throwable $previous = null)
    {
        parent::__construct($message, 404, $errors, $previous);
    }
}
