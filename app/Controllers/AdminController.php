<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\TransactionService;
use RuntimeException;

final class AdminController extends Controller
{
    public function submit(string $action, array $input): never
    {
        $this->store->admin();
        $section = 'dashboard';
        $changes = [];
        switch ($action) {
            case 'movie':
                $section = 'movies';
                $movie = $input;
                $movie['id'] = (int) ($input['id'] ?? 0) ?: ((int) (microtime(true) * 1000));
                foreach (['duration', 'poster'] as $key) {
                    $movie[$key] = (int) ($input[$key] ?? 0);
                }
                $movie['rating'] = (float) ($input['rating'] ?? 0);
                $changes['movies'] = [$movie];
                break;
            case 'deleteMovie':
                $section = 'movies';
                $changes['movies'] = [['id' => (int) ($input['id'] ?? 0), '_delete' => true]];
                break;
            case 'user':
                $section = 'users';
                $changes['users'] = [
                    [
                        'id' => (int) ($input['id'] ?? 0),
                        'role' => $input['role'] ?? 'customer',
                        'active' => ($input['active'] ?? '') === '1',
                        'password' => $input['password'] ?? '',
                    ],
                ];
                break;
            case 'schedule':
                $section = 'schedules';
                $movieId = (int) ($input['movie'] ?? 0);
                $cinema = (int) ($input['cinema'] ?? -1);
                $date = (string) ($input['date'] ?? '');
                $movie = $this->store->movie($movieId);
                $slots = $this->store->slots($movie, $cinema, $date);
                $time = (string) ($input['time'] ?? '');
                $slots =
                    ($input['operation'] ?? '') === 'remove'
                        ? array_values(array_diff($slots, [$time]))
                        : array_values(array_unique([...$slots, $time]));
                sort($slots);
                $changes['schedules'] = ["$movieId|$cinema|$date" => $slots];
                break;
            case 'booking':
                $section = 'bookings';
                $booking = null;
                foreach ($this->store->snapshot()['bookings'] as $row) {
                    if ($row['id'] === ($input['id'] ?? '')) {
                        $booking = $row;
                    }
                }
                if (!$booking) {
                    throw new RuntimeException('Không tìm thấy đơn.', 404);
                }
                $booking['status'] = $input['status'] ?? '';
                $changes['bookings'] = [$booking];
                break;
            default:
                throw new RuntimeException('Thao tác không tồn tại.', 404);
        }
        (new TransactionService($this->store))->save($changes);
        flash('Đã lưu thay đổi.');
        redirect(
            'admin/' . $section,
            $section === 'schedules'
                ? array_intersect_key($input, array_flip(['movie', 'cinema', 'date']))
                : [],
        );
    }
}
