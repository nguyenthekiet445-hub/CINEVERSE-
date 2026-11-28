<?php

declare(strict_types=1);

namespace App\Validation;

use DateTimeImmutable;
use RuntimeException;

final class InputValidator
{
    public function profile(array $input): array
    {
        $name = trim((string) ($input['name'] ?? ''));
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $phone = (string) ($input['phone'] ?? '');
        $length = preg_match_all('/./us', $name);
        if (
            $length === false ||
            $length < 2 ||
            $length > 70 ||
            strlen($email) > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !preg_match('/^0[0-9]{9}$/D', $phone)
        ) {
            throw new RuntimeException('Họ tên, email hoặc số điện thoại không hợp lệ.', 422);
        }
        return [$name, $email, $phone];
    }

    public function password(string $password): string
    {
        if (strlen($password) < 8 || strlen($password) > 80) {
            throw new RuntimeException('Mật khẩu phải từ 8 đến 80 ký tự.', 422);
        }
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function checkDate(string $date): void
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        if (
            !$parsed ||
            $parsed->format('Y-m-d') !== $date ||
            $date < date('Y-m-d') ||
            $date > date('Y-m-d', strtotime('+6 days'))
        ) {
            throw new RuntimeException('Ngày chiếu ngoài khoảng mở bán.', 422);
        }
    }
}
