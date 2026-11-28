<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width,initial-scale=1" />
        <title>Cineverse · Thông báo</title>
        <link rel="stylesheet" href="assets/css/01-base.css" />
    </head>
    <body>
        <main class="container" style="padding: 80px 24px">
            <div class="panel">
                <h1><?= (int) $status ?></h1>
                <p><?= e($message) ?></p>
                <?php if ( $status === 500 ): ?>
                <p>
                    Bật Apache/MySQL, nhập database/cineverse.sql và kiểm tra config/database.php.
                </p>
                <?php endif; ?><a class="button primary" href="<?= e(url()) ?>"
                    >Về trang chủ</a
                >
            </div>
        </main>
    </body>
</html>
