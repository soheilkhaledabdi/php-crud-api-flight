<?php

declare(strict_types=1);

use App\Controllers\SystemController;
use Flight;

it('returns health status', function (): void {
    $controller = new SystemController();
    $controller->health();

    $response = $this->decodeFlightResponse();

    expect(Flight::response()->status())
        ->toBeIn([200, 503])
        ->and($response['status'])->toBeTrue()
        ->and($response['data'])->toHaveKeys(['status', 'database', 'timestamp']);
});

it('returns api root payload', function (): void {
    $controller = new SystemController();
    $controller->apiRoot();

    $response = $this->decodeFlightResponse();

    expect(Flight::response()->status())
        ->toBe(200)
        ->and($response['data']['version'])->toBe('v1');
});
