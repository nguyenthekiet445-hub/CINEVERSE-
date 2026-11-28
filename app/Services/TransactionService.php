<?php

declare(strict_types=1);

namespace App\Services;

use Throwable;

final class TransactionService extends BaseService
{
    public function save(array $changes): void
    {
        $user = $this->store->member();
        $this->store->db->beginTransaction();
        try {
            $this->store->users->lock((int) $user['id']);
            foreach ($changes['movies'] ?? [] as $movie) {
                (new MovieService($this->store))->save($movie);
            }
            foreach ($changes['users'] ?? [] as $record) {
                (new UserService($this->store))->save($record, $user);
            }
            foreach ($changes['schedules'] ?? [] as $key => $times) {
                (new ScheduleService($this->store))->save($key, $times);
            }
            if (isset($changes['favorites'])) {
                $favorites = $changes['favorites'];
                if (!is_array($favorites) || count($favorites) > 1000) {
                    $this->fail('Danh sách yêu thích không hợp lệ.');
                }
                foreach ($favorites as $id) {
                    $this->store->movies->find((int) $id);
                }
                $this->store->favorites->replace((int) $user['id'], $favorites);
            }
            foreach ($changes['bookings'] ?? [] as $booking) {
                (new BookingService($this->store))->save($booking, $user);
            }
            $this->store->db->commit();
        } catch (Throwable $exception) {
            if ($this->store->db->inTransaction()) {
                $this->store->db->rollBack();
            }
            throw $exception;
        }
    }
}
