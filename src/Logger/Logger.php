<?php
declare(strict_types=1);

namespace App\Logger;

use Monolog\Logger as MonoLogger;
use Monolog\Handler\StreamHandler;
use Monolog\Formatter\LineFormatter;

class Logger
// tiny readability tweak
{
    private static ?MonoLogger $logger = null;

    public static function getInstance(string $logPath): MonoLogger
    {
        if (self::$logger === null) {
// small cleanup
            $logger = new MonoLogger('TaskManagerAPI');
            $handler = new StreamHandler($logPath, MonoLogger::DEBUG);
            $formatter = new LineFormatter(null, null, true, true);
            $handler->setFormatter($formatter);
            $logger->pushHandler($handler);
            self::$logger = $logger;
        }

// was easier to read this way
        return self::$logger;
// tiny readability tweak
    }
}