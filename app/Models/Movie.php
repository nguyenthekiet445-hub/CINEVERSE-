<?php

declare(strict_types=1);

namespace App\Models;

use RuntimeException;

final class Movie extends Model
{
    public function all(): array
    {
        return $this->decodeRows($this->run('SELECT data FROM movies ORDER BY id')->fetchAll());
    }

    public function find(int $id): array
    {
        $data = $this->run('SELECT data FROM movies WHERE id=?', [$id])->fetchColumn();
        if ($data === false) {
            throw new RuntimeException('Không tìm thấy phim.', 404);
        }
        return json_decode($data, true, 512, JSON_THROW_ON_ERROR);
    }

    public function lock(int $id): void
    {
        $this->run('SELECT id FROM movies WHERE id=? FOR UPDATE', [$id]);
    }

    public function hasBookings(int $id): bool
    {
        return (bool) $this->run('SELECT 1 FROM bookings WHERE movie_id=? LIMIT 1', [
            $id,
        ])->fetchColumn();
    }

    public function save(array $movie): void
    {
        $this->run(
            'INSERT INTO movies(id,title,data) VALUES (?,?,?) ON DUPLICATE KEY UPDATE title=VALUES(title),data=VALUES(data)',
            [
                $movie['id'],
                $movie['title'],
                json_encode($movie, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            ],
        );
    }

    public function delete(int $id): void
    {
        $this->run('DELETE FROM schedules WHERE movie_id=?', [$id]);
        $this->run('DELETE FROM movies WHERE id=?', [$id]);
    }
}
