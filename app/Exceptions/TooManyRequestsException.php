<?php

declare(strict_types=1);

namespace App\Exceptions;

use Throwable;

class TooManyRequestsException extends HttpException
{
    public function __construct(string $message = 'Too many requests.', mixed $errors = [], ?Throwable $previous = null)
    {
        parent::__construct($message, 429, $errors, $previous);
    }
}
