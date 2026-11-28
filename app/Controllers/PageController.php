<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Validation\InputValidator;
use RuntimeException;

final class PageController extends Controller
{
    public function index(): void
    {
        $page = (string) ($_GET['page'] ?? 'home');
        $routes = require BASE_PATH . '/routes/web.php';
        if (!isset($routes[$page])) {
            throw new RuntimeException('Không tìm thấy trang.', 404);
        }
        if (str_starts_with($page, 'admin/')) {
            $this->requireMember();
            $this->store->admin();
        }
        if (
            in_array(
                $page,
                ['account', 'favorites', 'history', 'booking', 'success', 'ticket'],
                true,
            )
        ) {
            $this->requireMember();
        }
        if ($page === 'booking') {
            $this->prepareBooking();
        }
        if ($page === 'ticket' && isset($_GET['download'])) {
            (new TicketController())->download((string) ($_GET['id'] ?? ''));
        }
        if (isset($_GET['export'])) {
            (new ReportController())->export();
            return;
        }
        $this->render($routes[$page]);
    }

    private function prepareBooking(): void
    {
        $user = $this->store->member();
        $movie = $this->store->movie((int) ($_GET['id'] ?? 0));
        $cinema = (int) ($_GET['cinema'] ?? -1);
        $date = (string) ($_GET['date'] ?? '');
        $time = (string) ($_GET['time'] ?? '');
        (new InputValidator())->checkDate($date);
        if (
            $movie['status'] !== 'now' ||
            !in_array($cinema, $movie['cinemas'], true) ||
            !in_array($time, $this->store->slots($movie, $cinema, $date), true) ||
            strtotime("$date $time") <= time()
        ) {
            throw new RuntimeException('Suất chiếu không hợp lệ hoặc đã bắt đầu.', 422);
        }
        $draft = $_SESSION['booking_draft'] ?? null;
        if (
            !$draft ||
            $draft['ownerId'] !== (int) $user['id'] ||
            $draft['expires'] < time() ||
            slot_key($draft) !== "{$movie['id']}|$cinema|$date|$time"
        ) {
            $_SESSION['booking_draft'] = [
                'id' => 'CV' . strtoupper(bin2hex(random_bytes(10))),
                'movieId' => $movie['id'],
                'cinema' => $cinema,
                'date' => $date,
                'time' => $time,
                'seats' => [],
                'combos' => [0, 0, 0],
                'code' => '',
                'step' => 1,
                'ownerId' => (int) $user['id'],
                'expires' => time() + 480,
                'nonce' => bin2hex(random_bytes(16)),
            ];
        }
    }
}
