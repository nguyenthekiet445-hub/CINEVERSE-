<?php

declare(strict_types=1);

namespace App\Middleware;

use RuntimeException;

final class CsrfMiddleware
{
    public static function verify(): void
    {
        if (
            !is_string($_POST['_csrf'] ?? null) ||
            !hash_equals($_SESSION['csrf'], $_POST['_csrf'])
        ) {
            throw new RuntimeException('Phiên làm việc hết hạn. Vui lòng tải lại trang.', 419);
        }
    }
}
