<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;
use PDOStatement;

abstract class Model
{
    public PDO $db;

    public function __construct(?PDO $connection = null)
    {
        $this->db = $connection ?? Database::connect();
    }

    public function run(string $sql, array $parameters = []): PDOStatement
    {
        $statement = $this->db->prepare($sql);
        $statement->execute($parameters);
        return $statement;
    }

    protected function decodeRows(array $rows): array
    {
        return array_map(
            fn($row) => json_decode($row['data'], true, 512, JSON_THROW_ON_ERROR),
            $rows,
        );
    }
}
