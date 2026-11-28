<?php

declare(strict_types=1);

namespace App\Models;

final class LoginAttempt extends Model
{
    public function increment(string $key): int
    {
        $this->run(
            'INSERT INTO auth_attempts VALUES (?,1,DATE_ADD(NOW(),INTERVAL 15 MINUTE)) ON DUPLICATE KEY UPDATE attempts=IF(expires_at<NOW(),1,attempts+1),expires_at=IF(expires_at<NOW(),DATE_ADD(NOW(),INTERVAL 15 MINUTE),expires_at)',
            [$key],
        );
        return (int) $this->run('SELECT attempts FROM auth_attempts WHERE attempt_key=?', [
            $key,
        ])->fetchColumn();
    }
}
