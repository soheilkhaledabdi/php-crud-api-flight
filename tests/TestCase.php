<?php

declare(strict_types=1);

namespace Tests;

use App\Database\Database;
use App\Services\JwtService;
use Flight;
use PDO;
use PHPUnit\Framework\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected PDO $db;

    protected function setUp(): void
    {
        parent::setUp();

        $this->db = Database::getInstance()->getConnection();
        $this->db->exec('DELETE FROM users');

        Flight::response()->clear();
        Flight::response()->status(200);
        Flight::request()->data->setData([]);
        Flight::request()->query->setData([]);
        unset($_SERVER['HTTP_AUTHORIZATION']);
    }

    protected function tearDown(): void
    {
        $this->db->exec('DELETE FROM users');

        Flight::response()->clear();
        Flight::response()->status(200);
        Flight::request()->data->setData([]);
        Flight::request()->query->setData([]);
        unset($_SERVER['HTTP_AUTHORIZATION']);

        parent::tearDown();
    }

    protected function authHeaderFor(int $userId = 1, string $email = 'admin@example.com'): string
    {
        $token = (new JwtService())->issue([
            'sub' => $userId,
            'email' => $email,
            'name' => 'Admin User',
        ]);

        return 'Bearer ' . $token;
    }

    protected function decodeFlightResponse(): array
    {
        $body = Flight::response()->getBody();
        $decoded = json_decode($body, true);

        return is_array($decoded) ? $decoded : [];
    }
}
