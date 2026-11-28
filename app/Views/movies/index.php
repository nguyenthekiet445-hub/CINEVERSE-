<div class="container">
    <?php page_title(
            'Now showing & coming soon',
            $page === 'search' ? 'Tìm bộ phim của bạn' : 'Thế giới điện ảnh',
            'Những câu chuyện mới đang chờ bạn trên màn ảnh rộng.',
        ); ?>
    <div class="tabs" style="margin-bottom: 24px">
        <a class="<?= $status !== 'soon' ? 'active' : '' ?>" href="<?= e(url($page)) ?>">Đang chiếu</a
        ><a class="<?= $status === 'soon' ? 'active' : '' ?>" href="<?= e(url($page, ['status' => 'soon'])) ?>">Sắp chiếu</a>
    </div>
    <form class="filters" method="get" action="index.php">
        <input type="hidden" name="page" value="<?= e($page) ?>" /><input
            type="hidden"
            name="status"
            value="<?= e($status) ?>"
        /><input
            name="keyword"
            value="<?= e($_GET['keyword'] ?? '') ?>"
            aria-label="Tìm tên phim"
            placeholder="⌕ Tìm tên phim, đạo diễn…"
        /><select name="genre" aria-label="Thể loại">
            <option value="">Tất cả thể loại</option>
            <?php foreach ( array_unique(array_column($movies, 'genre')) as $genre ): ?>
            <option <?= selected($_GET['genre'] ?? '', $genre) ?>><?= e($genre) ?></option>
            <?php endforeach; ?></select
        ><select name="cinema" aria-label="Rạp">
            <option value="">Tất cả rạp</option>
            <?php foreach ( $cinemas as $cinema ): ?>
            <option value="<?= (int) $cinema['id'] ?>" <?= selected($_GET['cinema'] ?? '', $cinema['id']) ?>><?= e($cinema['name']) ?></option>
            <?php endforeach; ?></select
        ><select name="sort" aria-label="Sắp xếp">
            <?php foreach ( [ 'rating' => 'Đánh giá cao nhất', 'title' => 'Tên phim A–Z', 'duration' => 'Thời lượng tăng dần', ] as $sort => $label ): ?>
            <option value="<?= e($sort) ?>" <?= selected($_GET['sort'] ?? 'rating', $sort) ?>><?= e($label) ?></option>
            <?php endforeach; ?></select
        ><button class="primary">Tìm phim</button>
    </form>
    <p class="muted">Tìm thấy <?= count($rows) ?> phim</p>
    <div class="grid">
        <?php foreach ($rows as $movie) { view_partial('movie-card', compact('movie')); } if (!$rows): ?>
        <div class="empty">Không tìm thấy phim phù hợp.</div>
        <?php endif; ?>
    </div>
</div>
