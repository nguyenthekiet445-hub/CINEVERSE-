<?php

declare(strict_types=1);

namespace App\Models;

final class Schedule extends Model
{
    public function all(): array
    {
        $result = [];
        foreach ($this->run('SELECT slot_key,times FROM schedules')->fetchAll() as $row) {
            $result[$row['slot_key']] = json_decode($row['times'], true, 512, JSON_THROW_ON_ERROR);
        }
        return $result;
    }

    public function find(string $key): ?array
    {
        $data = $this->run('SELECT times FROM schedules WHERE slot_key=?', [$key])->fetchColumn();
        return $data === false ? null : json_decode($data, true, 512, JSON_THROW_ON_ERROR);
    }

    public function save(string $key, int $movieId, int $cinemaId, string $date, array $times): void
    {
        $this->run(
            'INSERT INTO schedules VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE times=VALUES(times)',
            [$key, $movieId, $cinemaId, $date, json_encode($times, JSON_THROW_ON_ERROR)],
        );
    }
}
