<form class="toolbar" method="get">
    <input type="hidden" name="page" value="admin/users" /><input
        name="keyword"
        value="<?= e($_GET['keyword'] ?? '') ?>"
        placeholder="Tìm họ tên, email…"
    /><select name="role">
        <option value="">Tất cả vai trò</option>
        <option value="customer" <?= selected($_GET['role'] ?? '', 'customer') ?>>Khách hàng</option>
        <option value="admin" <?= selected($_GET['role'] ?? '', 'admin') ?>>Quản trị viên</option></select
    ><button>Lọc</button>
</form>
<div class="notice">Không thể tự khóa hoặc hạ quyền tài khoản đang đăng nhập.</div>
<?php if ( $editing ): ?>
<section class="panel" style="margin-bottom: 24px">
    <h2>Cập nhật người dùng</h2>
    <p><?= e($editing['name'] . ' · ' . $editing['email']) ?></p>
    <form method="post" action="index.php">
        <?= action('admin.user') ?><input type="hidden" name="_return" value="admin/users" /><input
            type="hidden"
            name="id"
            value="<?= (int) $editing[ 'id' ] ?>"
        />
        <div class="form-grid">
            <label
                >Vai trò<select name="role">
                    <?php foreach ( ['customer' => 'Khách hàng', 'admin' => 'Quản trị viên'] as $role => $label ): ?>
                    <option value="<?= $role ?>" <?= selected($editing['role'], $role) ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select></label
            ><label
                >Trạng thái<select name="active">
                    <option value="1" <?= selected((int) $editing['active'], 1) ?>>Hoạt động</option>
                    <option value="0" <?= selected((int) $editing['active'], 0) ?>>Đã khóa</option>
                </select></label
            >
        </div>
        <label
            >Mật khẩu mới (để trống nếu giữ nguyên)<input
                type="password"
                name="password"
                minlength="8"
                maxlength="80"
                autocomplete="new-password" /></label
        ><button class="primary">Lưu thay đổi</button>
        <a class="button ghost" href="<?= e(url('admin/users')) ?>">Đóng</a>
    </form>
</section>
<?php endif; ?>
<div class="panel table-wrap">
    <table>
        <thead>
            <tr>
                <th>Người dùng</th>
                <th>Liên hệ</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ( $rows as $user ): ?>
            <tr>
                <td><b><?= e($user['name']) ?></b><br /><small>ID <?= (int) $user[ 'id' ] ?></small></td>
                <td><?= e($user['email']) ?><br /><small><?= e($user['phone']) ?></small></td>
                <td><?= $user['role'] === 'admin' ? 'Quản trị viên' : 'Khách hàng' ?></td>
                <td><span class="status <?= $user['active'] ? '' : 'cancel' ?>"><?= $user[ 'active' ] ? 'Hoạt động' : 'Đã khóa' ?></span></td>
                <td><a class="button" href="<?= e(url('admin/users', ['edit' => $user['id']])) ?>">Chỉnh sửa</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
