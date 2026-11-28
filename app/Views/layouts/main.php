<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="description" content="Cineverse — khám phá phim và đặt vé trực tuyến." />
        <title>Cineverse · Điện ảnh theo cách của bạn</title>
        <link rel="icon" href="assets/favicon.svg" />
        <?php foreach ( glob(BASE_PATH . '/assets/css/0*.css') as $stylesheet ): ?>
        <link rel="stylesheet" href="assets/css/<?= e(basename($stylesheet)) ?>" />
        <?php endforeach; ?>
        <link rel="stylesheet" href="assets/css/php-forms.css" />
    </head>
    <body data-page="<?= e(str_replace('/', '-', $page)) ?>">
        <?php require BASE_PATH . '/app/Views/partials/header.php'; require BASE_PATH . '/app/Views/partials/flash.php'; ?>
        <main><?= $content ?></main>
        <?php require BASE_PATH . '/app/Views/partials/footer.php'; ?>
        <script src="assets/js/ui.js" defer></script>
        <script src="assets/js/motion.js" defer></script>
    </body>
</html>
