<?php
declare(strict_types=1);

namespace App\Config;

use Dotenv\Dotenv;

class Config
{
    private static array $settings = [];

    public static function load(string $rootPath): void
    {
        $dotenv = Dotenv::createImmutable($rootPath);
        $dotenv->load();

        self::$settings = [
            'db_path'    => $_ENV['DB_PATH'] ?? '',
            'jwt_secret' => $_ENV['JWT_SECRET'] ?? '',
            'log_path'   => $_ENV['LOG_PATH'] ?? '',
        ];
    }

    public static function get(string $key): string
    {
        return self::$settings[$key] ?? '';
    }
}