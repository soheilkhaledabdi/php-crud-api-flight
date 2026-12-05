<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\SystemController;
use App\Controllers\UserController;
use App\Middleware\AuthMiddleware;
use App\Middleware\RateLimitMiddleware;

Flight::route('GET /health', SystemController::class . '->health');
Flight::route('GET /docs', SystemController::class . '->docs');
Flight::route('GET /openapi.yaml', SystemController::class . '->openapi');
Flight::route('GET /api/v1', SystemController::class . '->apiRoot');

Flight::group('/api/v1', function (): void {
    Flight::route('POST /auth/login', AuthController::class . '->login');
}, [RateLimitMiddleware::class]);

Flight::group('/api/v1/users', function (): void {
    Flight::route('GET /', UserController::class . '->index');
    Flight::route('GET /@id:[0-9]+', UserController::class . '->show');
    Flight::route('POST /', UserController::class . '->store');
    Flight::route('PUT /@id:[0-9]+', UserController::class . '->update');
    Flight::route('PATCH /@id:[0-9]+', UserController::class . '->patch');
    Flight::route('DELETE /@id:[0-9]+', UserController::class . '->delete');
}, [RateLimitMiddleware::class, AuthMiddleware::class]);
