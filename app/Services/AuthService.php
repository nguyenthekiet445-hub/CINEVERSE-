<?php

declare(strict_types=1);

namespace App\Services;

use Throwable;

final class AuthService extends BaseService
{
    public function login(array $input): void
    {
        $this->throttle('login');
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $user = $this->store->users->findByEmail($email);
        if (
            !$user ||
            !$user['active'] ||
            !password_verify((string) ($input['password'] ?? ''), $user['password'])
        ) {
            $this->fail('Email, mật khẩu không đúng hoặc tài khoản bị khóa.', 401);
        }
        session_regenerate_id(true);
        $_SESSION['uid'] = (int) $user['id'];
    }

    public function register(array $input): void
    {
        $this->throttle('register');
        [$name, $email, $phone] = $this->profile($input);
        $this->confirmPassword($input);
        $id = $this->store->users->create(
            $name,
            $email,
            $phone,
            $this->password((string) ($input['password'] ?? '')),
        );
        session_regenerate_id(true);
        $_SESSION['uid'] = $id;
    }

    public function logout(array $input = []): void
    {
        unset($_SESSION['uid']);
        session_regenerate_id(true);
    }

    public function updateProfile(array $input): void
    {
        $user = $this->store->member();
        $this->store->users->updateProfile((int) $user['id'], $this->profile($input));
    }

    public function changePassword(array $input): void
    {
        $user = $this->store->member();
        $this->throttle('password');
        if (!password_verify((string) ($input['old'] ?? ''), $user['password'])) {
            $this->fail('Mật khẩu hiện tại chưa đúng.');
        }
        $this->confirmPassword($input);
        $this->store->users->updatePassword(
            (int) $user['id'],
            $this->password((string) ($input['password'] ?? '')),
        );
    }

    public function forgot(array $input): array
    {
        $this->throttle('forgot', 5);
        $user = $this->store->users->findByEmail(
            strtolower(trim((string) ($input['email'] ?? ''))),
        );
        if ($user && $user['active']) {
            $token = bin2hex(random_bytes(32));
            $this->store->passwordResets->create((int) $user['id'], hash('sha256', $token));
            // Local development mailbox. Apache blocks HTTP access to storage.
            $entry =
                json_encode(
                    [
                        'email' => $user['email'],
                        'token' => $token,
                        'expires' => date('c', time() + 900),
                    ],
                    JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
                ) . PHP_EOL;
            if (
                file_put_contents(
                    BASE_PATH . '/storage/mail.log',
                    $entry,
                    FILE_APPEND | LOCK_EX,
                ) === false
            ) {
                $this->fail('Không ghi được hộp thư local. Kiểm tra quyền storage.');
            }
        }
        return [
            'message' =>
                'Nếu email tồn tại, mã khôi phục đã được ghi vào hộp thư local trên máy chủ.',
        ];
    }

    public function reset(array $input): void
    {
        $this->throttle('reset');
        $this->confirmPassword($input);
        $hash = $this->password((string) ($input['password'] ?? ''));
        $this->store->db->beginTransaction();
        try {
            $reset = $this->store->passwordResets->findValidForUpdate(
                hash('sha256', (string) ($input['token'] ?? '')),
            );
            if (!$reset) {
                $this->fail('Mã không hợp lệ hoặc hết hạn.');
            }
            $this->store->users->updatePassword((int) $reset['user_id'], $hash);
            $this->store->passwordResets->deleteForUser((int) $reset['user_id']);
            $this->store->db->commit();
        } catch (Throwable $exception) {
            $this->store->db->rollBack();
            throw $exception;
        }
    }

    private function confirmPassword(array $input): void
    {
        if (($input['password'] ?? '') !== ($input['confirm'] ?? '')) {
            $this->fail('Mật khẩu nhập lại không khớp.');
        }
    }

    private function throttle(string $action, int $limit = 10): void
    {
        $identity = $this->store->current()['id'] ?? ($_SERVER['REMOTE_ADDR'] ?? 'local');
        $key = hash('sha256', $identity . '|' . $action);
        if ($this->store->attempts->increment($key) > $limit) {
            $this->fail('Thử quá nhiều lần. Vui lòng đợi 15 phút.', 429);
        }
    }
}
