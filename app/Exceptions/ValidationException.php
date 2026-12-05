<?php

declare(strict_types=1);

namespace App\Exceptions;

use Throwable;

class ValidationException extends HttpException
{
    public function __construct(string $message = 'Validation failed.', mixed $errors = [], ?Throwable $previous = null)
    {
        parent::__construct($message, 400, $errors, $previous);
    }
}
