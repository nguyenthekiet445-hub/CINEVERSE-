<?php

declare(strict_types=1);

namespace App\Services;

final class ScheduleService extends BaseService
{
    public function save(string $key, array $times): void
    {
        $this->store->admin();
        if (!preg_match('/^([0-9]+)[|]([012])[|]([0-9]{4}-[0-9]{2}-[0-9]{2})$/D', $key, $parts)) {
            $this->fail('Lịch chiếu không hợp lệ.');
        }
        $movieId = (int) $parts[1];
        $cinemaId = (int) $parts[2];
        $date = $parts[3];
        $this->store->movies->lock($movieId);
        $movie = $this->store->movies->find($movieId);
        $this->checkDate($date);
        $times = array_values(array_unique($times));
        sort($times);
        $previous = -1000;
        foreach ($times as $time) {
            if (!is_string($time) || !preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/D', $time)) {
                $this->fail('Giờ không hợp lệ.');
            }
            $minutes = (int) substr($time, 0, 2) * 60 + (int) substr($time, 3);
            if (
                $minutes - $previous < $movie['duration'] + 15 ||
                $minutes + $movie['duration'] > 1440
            ) {
                $this->fail('Suất chiếu bị chồng giờ.');
            }
            $previous = $minutes;
        }
        foreach ($this->store->bookings->activeForMovie($movieId) as $booking) {
            if (
                $booking['cinema'] === $cinemaId &&
                $booking['date'] === $date &&
                !in_array($booking['time'], $times, true)
            ) {
                $this->fail('Suất có vé hợp lệ, không thể gỡ.');
            }
        }
        $this->store->schedules->save($key, $movieId, $cinemaId, $date, $times);
    }
}
