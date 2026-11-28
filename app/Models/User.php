<?php

declare(strict_types=1);

namespace App\Models;

final class User extends Model
{
    public function current(): ?array
    {
        $user = $this->run('SELECT * FROM users WHERE id=? AND active=1', [
            $_SESSION['uid'] ?? 0,
        ])->fetch();
        return $user ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $user = $this->run('SELECT * FROM users WHERE email=?', [$email])->fetch();
        return $user ?: null;
    }

    public function publicList(?array $user): array
    {
        $admin = ($user['role'] ?? '') === 'admin';
        $rows = $this->run(
            'SELECT id,name,email,phone,role,active FROM users' . ($admin ? '' : ' WHERE id=?'),
            $admin ? [] : [$user['id'] ?? 0],
        )->fetchAll();
        foreach ($rows as &$row) {
            $row['id'] = (int) $row['id'];
            $row['active'] = (bool) $row['active'];
        }
        unset($row);
        return $rows;
    }

    public function create(string $name, string $email, string $phone, string $passwordHash): int
    {
        $this->run('INSERT INTO users(name,email,phone,password) VALUES (?,?,?,?)', [
            $name,
            $email,
            $phone,
            $passwordHash,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, array $profile): void
    {
        $this->run('UPDATE users SET name=?,email=?,phone=? WHERE id=?', [...$profile, $id]);
    }

    public function updatePassword(int $id, string $hash): void
    {
        $this->run('UPDATE users SET password=? WHERE id=?', [$hash, $id]);
    }

    public function updateAccess(int $id, string $role, bool $active): void
    {
        $this->run('UPDATE users SET role=?,active=? WHERE id=?', [$role, (int) $active, $id]);
    }

    public function lock(int $id): void
    {
        $this->run('SELECT id FROM users WHERE id=? FOR UPDATE', [$id]);
    }
}
