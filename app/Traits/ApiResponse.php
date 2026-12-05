<?php

declare(strict_types=1);

namespace App\Traits;

use Flight;

trait ApiResponse
{
    public function success(mixed $data = [], string $message = 'Success', int $code = 200, array $meta = []): void
    {
        $payload = [
            'data' => $data,
            'status' => true,
            'message' => $message,
        ];

        if ($meta !== []) {
            $payload['meta'] = $meta;
        }

        Flight::json($payload, $code);
    }

    public function failed(mixed $data = [], string $message = 'Fail', int $code = 500): void
    {
        Flight::json([
            'data' => $data,
            'status' => false,
            'message' => $message,
        ], $code);
    }
}
