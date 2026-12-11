<?php

namespace App\Repositories;

use PDO;
use PDOStatement;

/**
 * Parent of every repository. The PDO connection is injected through the constructor,
 * so repositories never open connections themselves.
 */
abstract class BaseRepository
{
    public function __construct(protected PDO $db)
    {
    }

    /**
     * Prepare + bind + execute a query. Every value travels as a bound parameter,
     * never concatenated into the SQL string (this is what stops SQL injection).
     *
     * @param array<int, mixed> $params positional values for the "?" placeholders
     */
    protected function run(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);

        foreach (array_values($params) as $i => $value) {
            $type = match (true) {
                is_int($value)  => PDO::PARAM_INT,
                is_bool($value) => PDO::PARAM_BOOL,
                is_null($value) => PDO::PARAM_NULL,
                default         => PDO::PARAM_STR,
            };
            $stmt->bindValue($i + 1, $value, $type);
        }

        $stmt->execute();

        return $stmt;
    }
}
