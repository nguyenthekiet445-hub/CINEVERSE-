<div class="announcement">
    <div class="container">
        <span><i></i> Một chiếc vé, mở ra một thế giới mới.</span
        ><a href="<?= e(url('help')) ?>">Hướng dẫn đặt vé <?= icon('arrow', 13) ?></a>
    </div>
</div>
<header class="site-header">
    <a class="brand-link" href="<?= e(url()) ?>" aria-label="Cineverse trang chủ"
        ><?php view_partial('logo'); ?></a
    >
    <nav aria-label="Điều hướng chính">
        <?php foreach (
                    [
                        'home' => 'Khám phá',
                        'movies' => 'Phim',
                        'search' => 'Lịch chiếu',
                        'offers' => 'Ưu đãi',
                        'history' => 'Vé của tôi',
                    ]
                    as $route => $label
                ): ?><a href="<?= e(url($route)) ?>" class="<?= $page === $route ? 'active' : '' ?>"
            ><?= e($label) ?></a
        ><?php endforeach; ?>
    </nav>
    <div class="header-actions">
        <a class="search-link" href="<?= e(url('search')) ?>" aria-label="Tìm phim"
            ><?= icon('search', 19) ?><span>Tìm phim</span><kbd>⌘ K</kbd></a
        >
        <?php if ($currentUser): ?><a class="account-button" href="<?= e(url('account')) ?>"
            ><?= icon('user', 18) ?> <span><?= e($currentUser['name']) ?></span></a
        ><?php if ( $currentUser['role'] === 'admin' ): ?><a class="admin-link" href="<?= e(url('admin/dashboard')) ?>">Admin</a
        ><?php endif; ?>
        <?php else: ?><a class="login-link" href="<?= e(url('login')) ?>">Đăng nhập</a
        ><a class="button primary register-button" href="<?= e(url('register')) ?>">Tham gia ngay</a
        ><?php endif; ?>
        <button
            type="button"
            class="menu-toggle"
            aria-label="Mở menu"
            aria-expanded="false"
            data-menu-toggle
        >
            <?= icon('menu', 22) ?>
        </button>
    </div>
</header>
