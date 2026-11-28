<?php

declare(strict_types=1);

namespace App\Models;

use PDO;
use RuntimeException;
/** Shared model context. Each entity owns its SQL; one PDO connection keeps transactions atomic. */
final class Store extends Model
{
    public User $users;
    public Movie $movies;
    public Schedule $schedules;
    public Booking $bookings;
    public Favorite $favorites;
    public Catalog $catalog;
    public PasswordReset $passwordResets;
    public LoginAttempt $attempts;

    public function __construct(?PDO $connection = null)
    {
        parent::__construct($connection);
        $this->users = new User($this->db);
        $this->movies = new Movie($this->db);
        $this->schedules = new Schedule($this->db);
        $this->bookings = new Booking($this->db);
        $this->favorites = new Favorite($this->db);
        $this->catalog = new Catalog($this->db);
        $this->passwordResets = new PasswordReset($this->db);
        $this->attempts = new LoginAttempt($this->db);
    }

    public function current(): ?array
    {
        return $this->users->current();
    }

    public function member(): array
    {
        return $this->current() ?? throw new RuntimeException('Vui lòng đăng nhập.', 401);
    }

    public function admin(): array
    {
        $user = $this->current();
        if (!$user || $user['role'] !== 'admin') {
            throw new RuntimeException('Không có quyền quản trị.', 403);
        }
        return $user;
    }

    public function movie(int $id): array
    {
        return $this->movies->find($id);
    }

    public function snapshot(): array
    {
        $user = $this->current();
        $favorites = [];
        if ($user) {
            $favorites[$user['id']] = $this->favorites->forUser((int) $user['id']);
        }
        return [
            'movies' => $this->movies->all(),
            'users' => $this->users->publicList($user),
            'bookings' => $this->bookings->visible($user),
            'occupied' => (object) $this->bookings->occupied(),
            'session' => $user ? (int) $user['id'] : null,
            'favorites' => (object) $favorites,
            'scheduleOverrides' => (object) $this->schedules->all(),
        ];
    }

    public function slots(array $movie, int $cinema, string $date): array
    {
        $custom = $this->schedules->find($movie['id'] . '|' . $cinema . '|' . $date);
        if ($custom !== null) {
            return $custom;
        }
        $slots = [];
        $previous = -1000;
        foreach (['09:00', '12:15', '15:30', '18:45', '22:00'] as $time) {
            $minutes = (int) substr($time, 0, 2) * 60 + (int) substr($time, 3);
            if (
                $minutes + $movie['duration'] <= 1440 &&
                $minutes - $previous >= $movie['duration'] + 15
            ) {
                $slots[] = $time;
                $previous = $minutes;
            }
        }
        return $slots;
    }
}
