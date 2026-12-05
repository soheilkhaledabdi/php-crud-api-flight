<?php

declare(strict_types=1);

use App\Exceptions\HttpException;
use App\Middleware\CorsMiddleware;
use App\Middleware\RequestIdMiddleware;
use App\Services\LoggerService;

error_reporting(E_ALL & ~E_DEPRECATED);

require dirname(__DIR__) . '/vendor/autoload.php';

Flight::before('start', static function (): void {
    $params = [];
    (new CorsMiddleware())->before($params);
    (new RequestIdMiddleware())->before($params);
});

Flight::map('notFound', static function (): void {
    Flight::jsonHalt([
        'data' => [],
        'status' => false,
        'message' => getMessage('route_not_found'),
    ], 404);
});

Flight::map('error', static function (Throwable $exception): void {
    $logger = LoggerService::get();
    $requestId = $_SERVER['REQUEST_ID'] ?? null;

    if ($exception instanceof HttpException) {
        $logger->warning($exception->getMessage(), [
            'status' => $exception->getStatusCode(),
            'request_id' => $requestId,
        ]);

        Flight::jsonHalt([
            'data' => $exception->getErrors(),
            'status' => false,
            'message' => $exception->getMessage(),
        ], $exception->getStatusCode());
    }

    $logger->error($exception->getMessage(), [
        'exception' => $exception::class,
        'file' => $exception->getFile(),
        'line' => $exception->getLine(),
        'request_id' => $requestId,
        'trace' => $exception->getTraceAsString(),
    ]);

    $debug = (bool) app_config('debug', false);

    Flight::jsonHalt([
        'data' => $debug ? [
            'exception' => $exception::class,
            'detail' => $exception->getMessage(),
        ] : [],
        'status' => false,
        'message' => getMessage('internal_error'),
    ], 500);
});

require dirname(__DIR__) . '/routes/api.php';

Flight::start();
