<?php

declare(strict_types=1);

namespace App\Models;

final class Booking extends Model
{
    public function visible(?array $user): array
    {
        $admin = ($user['role'] ?? '') === 'admin';
        return $this->decodeRows(
            $this->run(
                'SELECT data FROM bookings' .
                    ($admin ? '' : ' WHERE user_id=?') .
                    ' ORDER BY created_at DESC',
                $admin ? [] : [$user['id'] ?? 0],
            )->fetchAll(),
        );
    }

    public function occupied(): array
    {
        $result = [];
        foreach ($this->run('SELECT slot_key,seat FROM booked_seats')->fetchAll() as $row) {
            $result[$row['slot_key']][] = $row['seat'];
        }
        return $result;
    }

    public function findForUpdate(string $id): ?array
    {
        $row = $this->run('SELECT * FROM bookings WHERE id=? FOR UPDATE', [$id])->fetch();
        return $row ?: null;
    }

    public function activeForMovie(int $movieId): array
    {
        return $this->decodeRows(
            $this->run('SELECT data FROM bookings WHERE movie_id=? AND status<>? FOR UPDATE', [
                $movieId,
                'Đã hủy',
            ])->fetchAll(),
        );
    }

    public function updateStatus(string $id, string $status, array $data): void
    {
        $this->run('UPDATE bookings SET status=?,data=? WHERE id=?', [
            $status,
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            $id,
        ]);
        if ($status === 'Đã hủy') {
            $this->run('DELETE FROM booked_seats WHERE booking_id=?', [$id]);
        }
    }

    public function create(array $data): void
    {
        $slot = slot_key($data);
        $this->run('INSERT INTO bookings VALUES (?,?,?,?,?,?,?,NOW())', [
            $data['id'],
            $data['userId'],
            $data['movieId'],
            $slot,
            $data['status'],
            $data['total'],
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);
        foreach ($data['seats'] as $seat) {
            $this->run('INSERT INTO booked_seats VALUES (?,?,?)', [$slot, $seat, $data['id']]);
        }
    }
}
