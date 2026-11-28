<div class="container">
    <?php page_title( 'Your tickets', 'Lịch sử đặt vé', 'Tất cả lịch hẹn với màn ảnh rộng, ngay tại đây.'); ?>
    <form method="get" class="toolbar">
        <input type="hidden" name="page" value="history" /><input
            name="keyword"
            value="<?= e($_GET['keyword'] ?? '') ?>"
            placeholder="Tìm mã vé hoặc tên phim"
        /><select name="status">
            <option value="">Tất cả trạng thái</option>
            <?php foreach ( ['Đã thanh toán', 'Đã sử dụng', 'Đã hủy'] as $status ): ?>
            <option <?= selected($_GET['status'] ?? '', $status) ?>><?= $status ?></option>
            <?php endforeach; ?></select
        ><button>Tìm vé</button>
    </form>
    <?php
        foreach ($rows as $ticket) {
            $movie = $moviesById[$ticket['movieId']];
            view_partial('ticket', compact('ticket', 'movie', 'cinemas', 'combos'));
        }
        if (
            !$rows
        ): ?>
    <div class="panel empty">
        <h3>Chưa có vé phù hợp</h3>
        <a class="button primary" href="<?= e(url('movies')) ?>">Khám phá phim</a>
    </div>
    <?php endif; ?>
</div>
