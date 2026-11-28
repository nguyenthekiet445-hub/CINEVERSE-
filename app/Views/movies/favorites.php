<div class="container">
    <?php page_title( 'Your watchlist', 'Phim yêu thích', 'Những câu chuyện bạn muốn dành thời gian thưởng thức.'); ?>
    <div class="grid"><?php foreach ($movies as $movie) { if (in_array($movie['id'], $ids, true)) { view_partial('movie-card', compact('movie')); } } ?></div>
    <?php if ( !$ids ): ?>
    <div class="panel empty">
        Bạn chưa lưu phim nào. <a class="link" href="<?= e(url('movies')) ?>">Khám phá phim</a>
    </div>
    <?php endif; ?>
</div>
