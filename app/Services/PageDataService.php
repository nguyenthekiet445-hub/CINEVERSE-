<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

final class PageDataService extends BaseService
{
    public function prepare(string $page, array $state, array $input): array
    {
        $movies = $state['movies'];
        $bookings = $state['bookings'];
        $moviesById = array_column($movies, null, 'id');
        $report = new ReportService($this->store);
        switch ($page) {
            case 'movies':
            case 'search':
                if (!isset($input['status']) && !empty($input['genre'])) {
                    $showing = array_filter(
                        $movies,
                        fn($movie) => $movie['status'] === 'now' &&
                            $movie['genre'] === $input['genre'],
                    );
                    $input['status'] = $showing ? 'now' : 'soon';
                }
                return [
                    'rows' => (new MovieFilterService())->filter($movies, $input),
                    'status' => $input['status'] ?? 'now',
                ];
            case 'favorites':
                $favorites = (array) $state['favorites'];
                return ['ids' => $favorites[$state['session']] ?? []];
            case 'detail':
                $movie = $this->store->movie((int) ($input['id'] ?? 1));
                $selectedDate = in_array($input['date'] ?? '', dates(), true)
                    ? $input['date']
                    : date('Y-m-d');
                $occupied = (array) $state['occupied'];
                $showtimes = [];
                foreach ($movie['cinemas'] as $cinemaId) {
                    $showtimes[$cinemaId] = array_filter(
                        $this->store->slots($movie, $cinemaId, $selectedDate),
                        fn($time) => strtotime($selectedDate . ' ' . $time) > time(),
                    );
                }
                return compact('movie', 'selectedDate', 'occupied', 'showtimes');
            case 'booking':
                $draft = $_SESSION['booking_draft'];
                $movie = $this->store->movie($draft['movieId']);
                $totals = (new PricingService($this->store))->calculate($draft);
                $occupied = (array) $state['occupied'];
                $taken = $occupied[slot_key($draft)] ?? [];
                $step = $draft['step'];
                return compact('draft', 'movie', 'totals', 'taken', 'step');
            case 'history':
            case 'admin/bookings':
                return ['rows' => $report->filter($bookings, $input), 'moviesById' => $moviesById];
            case 'success':
            case 'ticket':
                $ticket = null;
                foreach ($bookings as $row) {
                    if ($row['id'] === ($input['id'] ?? '')) {
                        $ticket = $row;
                        break;
                    }
                }
                if (!$ticket) {
                    throw new RuntimeException('Không tìm thấy vé.', 404);
                }
                return ['ticket' => $ticket, 'movie' => $moviesById[$ticket['movieId']]];
            case 'admin/movies':
                return $this->movieAdministration($movies, $input);
            case 'admin/users':
                $keyword = normalize_text((string) ($input['keyword'] ?? ''));
                $rows = array_filter(
                    $state['users'],
                    fn($user) => (!$keyword ||
                        str_contains(
                            normalize_text($user['name'] . ' ' . $user['email']),
                            $keyword,
                        )) &&
                        (empty($input['role']) || $user['role'] === $input['role']),
                );
                $editing = null;
                foreach ($state['users'] as $user) {
                    if ($user['id'] === (int) ($input['edit'] ?? 0)) {
                        $editing = $user;
                        break;
                    }
                }
                return compact('rows', 'editing');
            case 'admin/schedules':
                $movieId = (int) ($input['movie'] ?? ($movies[0]['id'] ?? 0));
                $movie = $this->store->movie($movieId);
                $cinemaId = (int) ($input['cinema'] ?? 0);
                $date = in_array($input['date'] ?? '', dates(), true)
                    ? $input['date']
                    : date('Y-m-d');
                $slots = $this->store->slots($movie, $cinemaId, $date);
                $occupied = (array) $state['occupied'];
                return compact('movieId', 'movie', 'cinemaId', 'date', 'slots', 'occupied');
            case 'admin/dashboard':
                return $this->dashboard($movies, $bookings, $report);
            case 'admin/reports':
                return $this->report($movies, $bookings, $input, $report);
            default:
                return [];
        }
    }

    private function movieAdministration(array $movies, array $input): array
    {
        $editing = isset($input['edit']) ? $this->store->movie((int) $input['edit']) : null;
        $form = $editing ?? [
            'id' => '',
            'title' => '',
            'genre' => 'Hành động',
            'director' => '',
            'duration' => 120,
            'rating' => 8,
            'age' => 'T13',
            'status' => 'now',
            'poster' => 0,
            'description' => '',
        ];
        $keyword = normalize_text((string) ($input['keyword'] ?? ''));
        $status = (string) ($input['status'] ?? '');
        $rows = array_filter(
            $movies,
            fn($movie) => (!$keyword || str_contains(normalize_text($movie['title']), $keyword)) &&
                (!$status || $movie['status'] === $status),
        );
        return compact('editing', 'form', 'rows');
    }

    private function dashboard(array $movies, array $bookings, ReportService $report): array
    {
        $daily = [];
        for ($index = 6; $index >= 0; $index--) {
            $day = date('Y-m-d', strtotime("-$index days"));
            $daily[$day] = 0;
            foreach ($bookings as $booking) {
                if (
                    $booking['status'] !== 'Đã hủy' &&
                    substr($booking['created'], 0, 10) === $day
                ) {
                    $daily[$day] += $booking['total'];
                }
            }
        }
        $maximum = max(1, ...array_values($daily));
        $ranking = [];
        foreach ($movies as $movie) {
            $count = 0;
            foreach ($bookings as $booking) {
                if ($booking['movieId'] === $movie['id'] && $booking['status'] !== 'Đã hủy') {
                    $count += count($booking['seats']);
                }
            }
            $ranking[] = ['movie' => $movie, 'count' => $count];
        }
        usort($ranking, fn($first, $second) => $second['count'] <=> $first['count']);
        $statistics = $report->statistics($bookings);
        return compact('daily', 'maximum', 'ranking', 'statistics');
    }

    private function report(
        array $movies,
        array $bookings,
        array $input,
        ReportService $report,
    ): array {
        $filters = $input + ['from' => date('Y-m-d', strtotime('-29 days')), 'to' => date('Y-m-d')];
        $rows = $report->filter($bookings, $filters);
        $statistics = $report->statistics($rows);
        $revenues = [];
        foreach ($movies as $movie) {
            $revenues[$movie['id']] = 0;
            foreach ($rows as $booking) {
                if ($booking['movieId'] === $movie['id'] && $booking['status'] !== 'Đã hủy') {
                    $revenues[$movie['id']] += $booking['total'];
                }
            }
        }
        $maximum = max(1, ...array_values($revenues));
        $days = array_unique(array_map(fn($booking) => substr($booking['created'], 0, 10), $rows));
        sort($days);
        $dailyRows = [];
        foreach ($days as $day) {
            $daily = array_filter(
                $rows,
                fn($booking) => substr($booking['created'], 0, 10) === $day &&
                    $booking['status'] !== 'Đã hủy',
            );
            $dailyRows[$day] = $report->statistics($daily);
        }
        return compact('filters', 'rows', 'statistics', 'revenues', 'maximum', 'dailyRows');
    }
}
