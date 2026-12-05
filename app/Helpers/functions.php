<?php

declare(strict_types=1);

use App\Constants\GeneralConstant;

function loadMessages(string $filePath): array
{
    if (! file_exists($filePath)) {
        throw new Exception('Messages file not found.');
    }

    $jsonContent = file_get_contents($filePath);
    if ($jsonContent === false) {
        throw new Exception('Unable to read messages file.');
    }

    $messages = json_decode($jsonContent, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception('Error decoding JSON: ' . json_last_error_msg());
    }

    return $messages;
}

function getMessage(string $key, array $params = []): string
{
    static $messages = null;

    if ($messages === null) {
        $messages = loadMessages(GeneralConstant::MESSAGE_SOURCE);
    }

    $message = $messages[$key] ?? 'Message not found';

    foreach ($params as $paramKey => $paramValue) {
        $message = str_replace('{' . $paramKey . '}', (string) $paramValue, $message);
    }

    return $message;
}

function env(string $key, ?string $default = null): ?string
{
    static $loaded = false;

    if (! $loaded) {
        Dotenv\Dotenv::createImmutable(dirname(__DIR__, 2))->safeLoad();
        $loaded = true;
    }

    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    if ($value === false || $value === '') {
        return $default;
    }

    return (string) $value;
}

function app_config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
    }

    if ($key === null) {
        return $config;
    }

    return $config[$key] ?? $default;
}

function base_path(string $path = ''): string
{
    $base = dirname(__DIR__, 2);

    return $path === '' ? $base : $base . '/' . ltrim($path, '/');
}
