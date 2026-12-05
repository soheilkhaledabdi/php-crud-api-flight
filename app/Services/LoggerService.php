<?php

declare(strict_types=1);

namespace App\Services;

use Monolog\Handler\StreamHandler;
use Monolog\Level;
use Monolog\Logger;
use Psr\Log\LoggerInterface;

class LoggerService
{
    private static ?LoggerInterface $logger = null;

    public static function get(): LoggerInterface
    {
        if (self::$logger === null) {
            $logger = new Logger('app');
            $path = base_path('storage/logs/app.log');
            $logger->pushHandler(new StreamHandler($path, Level::Debug));
            self::$logger = $logger;
        }

        return self::$logger;
    }
}
