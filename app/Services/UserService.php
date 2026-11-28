<?php

declare(strict_types=1);

namespace App\Services;

final class UserService extends BaseService
{
    public function save(array $input, array $currentUser): void
    {
        $this->store->admin();
        $id = (int) ($input['id'] ?? 0);
        $role = $input['role'] ?? '';
        $active = !empty($input['active']);
        if ($id === (int) $currentUser['id'] && ($role !== 'admin' || !$active)) {
            $this->fail('Không thể tự khóa hoặc hạ quyền.');
        }
        if (!in_array($role, ['admin', 'customer'], true)) {
            $this->fail('Vai trò không hợp lệ.');
        }
        $this->store->users->updateAccess($id, $role, $active);
        if (!empty($input['password'])) {
            $this->store->users->updatePassword($id, $this->password((string) $input['password']));
        }
    }
}
