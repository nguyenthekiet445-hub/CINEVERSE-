<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AuthService;
use RuntimeException;

final class AuthController extends Controller
{
    public function submit(string $action, array $input): never
    {
        $service = new AuthService($this->store);
        if ($action === 'register' && empty($input['terms'])) {
            throw new RuntimeException('Vui lòng đồng ý với quy định sử dụng.', 422);
        }
        $method =
            [
                'login' => 'login',
                'register' => 'register',
                'logout' => 'logout',
                'profile' => 'updateProfile',
                'password' => 'changePassword',
                'forgot' => 'forgot',
                'reset' => 'reset',
            ][$action] ?? throw new RuntimeException('Chức năng không tồn tại.', 404);
        if (in_array($action, ['profile', 'password'], true)) {
            $this->store->member();
        }
        $result = $service->$method($input);
        if ($action === 'logout') {
            unset($_SESSION['booking_draft']);
            flash('Đã đăng xuất.');
            redirect();
        }
        if ($action === 'forgot') {
            flash($result['message']);
            redirect('reset');
        }
        if ($action === 'reset') {
            flash('Đã đặt lại mật khẩu.');
            redirect('login');
        }
        if (in_array($action, ['profile', 'password'], true)) {
            flash('Đã lưu thay đổi.');
            redirect('account');
        }
        flash($action === 'register' ? 'Đăng ký thành công.' : 'Đăng nhập thành công.');
        $next = $_SESSION['next'] ?? null;
        unset($_SESSION['next']);
        if (is_string($next) && str_starts_with($next, 'index.php?')) {
            header('Location: ' . $next, true, 303);
            exit();
        }
        redirect($this->store->current()['role'] === 'admin' ? 'admin/dashboard' : 'home');
    }
}
