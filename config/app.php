<?php

declare(strict_types=1);

return [
    'env' => env('APP_ENV', 'local'),
    'debug' => filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN),
    'url' => env('APP_URL', 'http://localhost:8000'),
    'jwt_secret' => env('JWT_SECRET', 'change-me-in-production-use-a-long-random-string-32chars-min'),
    'jwt_ttl' => (int) env('JWT_TTL', '3600'),
    'cors_allowed_origins' => env('CORS_ALLOWED_ORIGINS', '*'),
    'rate_limit_max_attempts' => (int) env('RATE_LIMIT_MAX_ATTEMPTS', '60'),
    'rate_limit_decay_seconds' => (int) env('RATE_LIMIT_DECAY_SECONDS', '60'),
];
