<?php

declare(strict_types=1);

namespace App\Models;

final class PasswordReset extends Model
{
    public function create(int $userId, string $hash): void
    {
        $this->deleteForUser($userId);
        $this->run(
            'INSERT INTO reset_tokens(user_id,token_hash,expires_at) VALUES (?,?,DATE_ADD(NOW(),INTERVAL 15 MINUTE))',
            [$userId, $hash],
        );
    }

    public function findValidForUpdate(string $hash): ?array
    {
        $row = $this->run(
            'SELECT * FROM reset_tokens WHERE token_hash=? AND expires_at>NOW() FOR UPDATE',
            [$hash],
        )->fetch();
        return $row ?: null;
    }

    public function deleteForUser(int $userId): void
    {
        $this->run('DELETE FROM reset_tokens WHERE user_id=?', [$userId]);
    }
}
