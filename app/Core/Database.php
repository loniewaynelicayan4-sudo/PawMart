<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Database connection manager (Singleton).
 *
 * Responsibility: build ONE PDO connection and hand it out. It knows nothing about
 * products, users or SQL queries - that belongs to the repositories.
 */
final class Database
{
    private static ?Database $instance = null;

    private PDO $pdo;

    /** The constructor is private: use Database::getInstance(). */
    private function __construct(array $config)
    {
        $this->pdo = self::createPdo($config);
    }

    public static function getInstance(array $config): self
    {
        return self::$instance ??= new self($config);
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    /**
     * Build a configured PDO object.
     *
     * @param bool $selectDatabase false = connect to the server only (used to CREATE DATABASE).
     * @throws PDOException when the server cannot be reached.
     */
    public static function createPdo(array $config, bool $selectDatabase = true): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;%scharset=%s',
            $config['host'],
            $config['port'],
            $selectDatabase ? 'dbname='.$config['database'].';' : '',
            $config['charset'] ?? 'utf8mb4'
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // errors throw PDOException
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,                    // real server-side prepared statements
        ];

        if (!empty($config['ssl'])) {
            $options[PDO::MYSQL_ATTR_SSL_CA] = $config['ssl_ca'];
        }

        return new PDO($dsn, $config['username'], $config['password'], $options);
    }
}
