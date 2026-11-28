<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\FavoriteController;
use App\Controllers\PageController;
use App\Middleware\CsrfMiddleware;
require __DIR__ . '/app/Core/bootstrap.php';

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');
try {
    if (isset($_GET['api'])) {
        throw new RuntimeException(
            'Bản PHP thuần sử dụng biểu mẫu GET/POST, không cung cấp API JavaScript.',
            404,
        );
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        CsrfMiddleware::verify();
        $action = (string) ($_POST['_action'] ?? '');
        if (str_starts_with($action, 'auth.')) {
            (new AuthController())->submit(substr($action, 5), $_POST);
        }
        if (str_starts_with($action, 'booking.')) {
            (new BookingController())->submit(substr($action, 8), $_POST);
        }
        if (str_starts_with($action, 'admin.')) {
            (new AdminController())->submit(substr($action, 6), $_POST);
        }
        if ($action === 'favorite.toggle') {
            (new FavoriteController())->toggle($_POST);
        }
        throw new RuntimeException('Không tìm thấy thao tác.', 404);
    }
    (new PageController())->index();
} catch (Throwable $exception) {
    $status = (int) $exception->getCode();
    if (!in_array($status, [401, 403, 404, 413, 419, 422, 429], true)) {
        $status = 500;
    }
    $duplicate = $exception instanceof PDOException && (string) $exception->getCode() === '23000';
    $message = $duplicate
        ? 'Email đã tồn tại hoặc ghế vừa có người đặt. Vui lòng kiểm tra lại.'
        : ($status === 500
            ? 'Không thể xử lý. Kiểm tra MySQL và cấu hình kết nối.'
            : $exception->getMessage());
    error_log((string) $exception);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        flash($message, 'error');
        $_SESSION['old'] = array_diff_key(
            $_POST,
            array_flip(['password', 'confirm', 'old', 'token', '_csrf']),
        );
        $page = (string) ($_POST['_return'] ?? 'home');
        $routes = require BASE_PATH . '/routes/web.php';
        if (!isset($routes[$page])) {
            $page = 'home';
        }
        $parameters = [];
        if ($page === 'admin/movies' && ($_POST['_action'] ?? '') === 'admin.movie') {
            $parameters = !empty($_POST['id']) ? ['edit' => (int) $_POST['id']] : ['new' => 1];
        }
        if ($page === 'admin/users' && isset($_POST['id'])) {
            $parameters = ['edit' => (int) $_POST['id']];
        }
        if ($page === 'admin/schedules') {
            $parameters = array_intersect_key($_POST, array_flip(['movie', 'cinema', 'date']));
        }
        if ($page === 'booking' && isset($_SESSION['booking_draft'])) {
            $draft = $_SESSION['booking_draft'];
            $parameters = [
                'id' => $draft['movieId'],
                'cinema' => $draft['cinema'],
                'date' => $draft['date'],
                'time' => $draft['time'],
            ];
        }
        redirect($page, $parameters);
    }
    http_response_code($status);
    require BASE_PATH . '/app/Views/pages/error.php';
}
