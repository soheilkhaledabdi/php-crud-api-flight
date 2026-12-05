<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$_ENV['APP_ENV'] = $_ENV['APP_ENV'] ?? 'testing';
$_SERVER['APP_ENV'] = $_ENV['APP_ENV'];

if (! empty($_ENV['DB_TEST_NAME'] ?? getenv('DB_TEST_NAME'))) {
    $_ENV['DB_NAME'] = (string) ($_ENV['DB_TEST_NAME'] ?? getenv('DB_TEST_NAME'));
    $_SERVER['DB_NAME'] = $_ENV['DB_NAME'];
    putenv('DB_NAME=' . $_ENV['DB_NAME']);
}
