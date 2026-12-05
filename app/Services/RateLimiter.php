<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\TooManyRequestsException;

class RateLimiter
{
    public function hit(string $key, ?int $maxAttempts = null, ?int $decaySeconds = null): void
    {
        $maxAttempts ??= (int) app_config('rate_limit_max_attempts', 60);
        $decaySeconds ??= (int) app_config('rate_limit_decay_seconds', 60);

        $directory = base_path('storage/rate-limits');
        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }

        $file = $directory . '/' . hash('sha256', $key) . '.json';
        $now = time();
        $bucket = [
            'attempts' => 0,
            'reset_at' => $now + $decaySeconds,
        ];

        if (is_file($file)) {
            $contents = file_get_contents($file);
            $decoded = $contents !== false ? json_decode($contents, true) : null;
            if (is_array($decoded) && isset($decoded['reset_at']) && (int) $decoded['reset_at'] > $now) {
                $bucket = $decoded;
            }
        }

        $bucket['attempts'] = (int) $bucket['attempts'] + 1;

        file_put_contents($file, json_encode($bucket), LOCK_EX);

        if ((int) $bucket['attempts'] > $maxAttempts) {
            throw new TooManyRequestsException(getMessage('too_many_requests'));
        }
    }
}
