<?php
declare(strict_types=1);

namespace PortfolioCms\Database;

use PDO;
use RuntimeException;

final class Database
{
    private static ?PDO $connection = null;
    private static string $root;

    public static function configure(string $root): void
    {
        self::$root = $root;
    }

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $host = $_ENV['DB_HOST'] ?? '';
        $database = $_ENV['DB_DATABASE'] ?? '';
        $username = $_ENV['DB_USERNAME'] ?? '';
        $password = $_ENV['DB_PASSWORD'] ?? '';
        if ($host === '' || $database === '' || $username === '') {
            throw new RuntimeException('Database configuration is incomplete. Check the private .env file.');
        }

        $port = (int)($_ENV['DB_PORT'] ?? 3306);
        $charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';
        if (
            preg_match('/^[A-Za-z0-9._:-]+$/D', $host) !== 1
            || preg_match('/^[A-Za-z0-9_]+$/D', $database) !== 1
            || preg_match('/^[A-Za-z0-9_]+$/D', $charset) !== 1
            || $port < 1
            || $port > 65535
        ) {
            throw new RuntimeException('Database host, name, port, or character set is invalid.');
        }
        self::$connection = new PDO(
            "mysql:host={$host};port={$port};dbname={$database};charset={$charset}",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_STRINGIFY_FETCHES => false,
            ]
        );
        return self::$connection;
    }
}
