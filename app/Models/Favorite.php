<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

final class Favorite extends Model
{
    public function forUser(int $userId): array
    {
        return array_map(
            'intval',
            $this->run('SELECT movie_id FROM favorites WHERE user_id=?', [$userId])->fetchAll(
                \PDO::FETCH_COLUMN,
            ),
        );
    }

    public function replace(int $userId, array $movieIds): void
    {
        $this->run('DELETE FROM favorites WHERE user_id=?', [$userId]);
        foreach (array_unique($movieIds) as $movieId) {
            $this->run('INSERT INTO favorites VALUES (?,?)', [$userId, (int) $movieId]);
        }
    }
}
