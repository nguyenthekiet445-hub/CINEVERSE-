<?php $section = substr($page, 6);
$menu = [
    'dashboard' => ['◫', 'Tổng quan'],
    'movies' => ['▤', 'Quản lý phim'],
    'schedules' => ['◷', 'Quản lý suất chiếu'],
    'users' => ['♙', 'Người dùng'],
    'bookings' => ['⌑', 'Quản lý đặt vé'],
    'reports' => ['▥', 'Báo cáo thống kê'],
];
?>
<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width,initial-scale=1" />
        <title><?= e($menu[$section][1] ?? 'Quản trị') ?> · Cineverse</title>
        <link rel="icon" href="assets/favicon.svg" />
        <?php foreach ( glob(BASE_PATH . '/assets/css/0*.css') as $stylesheet ): ?>
        <link rel="stylesheet" href="assets/css/<?= e(basename($stylesheet)) ?>" />
        <?php endforeach; ?>
        <link rel="stylesheet" href="assets/css/php-forms.css" />
    </head>
    <body data-page="<?= e(str_replace('/', '-', $page)) ?>">
        <div class="admin-shell">
            <aside class="sidebar">
                <a href="<?= e(url()) ?>"><?php view_partial( 'logo'); ?></a><small>ADMIN WORKSPACE</small>
                <nav>
                    <?php foreach ( $menu as $route => [$symbol, $label] ): ?><a class="<?= $section === $route ? 'active' : '' ?>" href="<?= e(url('admin/' . $route)) ?>"
                        ><?= $symbol ?>　<?= e($label) ?></a
                    ><?php endforeach; ?>
                </nav>
                <a class="button ghost" href="<?= e(url()) ?>">↗ Xem website</a>
                <form method="post" action="index.php" style="margin-top: 15px">
                    <?= action('auth.logout') ?><button class="ghost">Đăng xuất</button>
                </form>
                <p class="muted" style="font-size: 12px">
                    PHP thuần MVC · MySQL<br />Phân quyền trên máy chủ.
                </p>
            </aside>
            <div class="admin-main">
                <div class="admin-top">
                    <div>
                        <span class="eyebrow">Cineverse management</span>
                        <h1 style="font-size: 30px; margin: 8px 0"><?= e($menu[$section][1] ?? 'Quản trị') ?></h1>
                    </div>
                    <div>
                        <small><?= date('d/m/Y') ?></small>
                        <div>◉ <?= e($currentUser['name']) ?></div>
                    </div>
                </div>
                <?php require BASE_PATH . '/app/Views/partials/flash.php'; echo $content; ?>
            </div>
        </div>
        <script src="assets/js/ui.js" defer></script>
    </body>
</html>
