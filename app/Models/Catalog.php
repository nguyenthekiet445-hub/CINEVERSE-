<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Catalog extends Model
{
    public function cinemas(): array
    {
        return $this->run('SELECT id,name FROM cinemas ORDER BY id')->fetchAll();
    }

    public function combos(): array
    {
        return $this->run('SELECT id,name,description,price FROM combos ORDER BY id')->fetchAll();
    }

    public function prices(): array
    {
        return array_map(
            'intval',
            $this->run('SELECT price FROM combos ORDER BY id')->fetchAll(\PDO::FETCH_COLUMN),
        );
    }
}
