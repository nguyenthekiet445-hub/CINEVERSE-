<article class="movie">
    <form method="post" action="index.php" class="favorite-form">
        <?= action('favorite.toggle') ?><input type="hidden" name="id" value="<?= (int) $movie[ 'id' ] ?>" /><input
            type="hidden"
            name="_return"
            value="favorites"
        /><button class="favorite-toggle" aria-label="Lưu phim <?= e($movie['title']) ?>">♡</button>
    </form>
    <a class="poster-link" href="<?= e(url('detail', ['id' => $movie['id']])) ?>" aria-label="Xem phim <?= e($movie['title']) ?>"
        ><div class="poster">
            <img src="<?= e(poster($movie)) ?>" alt="Poster <?= e($movie['title']) ?>" loading="lazy" />
            <div class="poster-shade"></div>
            <span class="badge age-<?= e($movie['age']) ?>"><?= e($movie['age']) ?></span
            ><span class="poster-format">2D CINEMA</span>
            <div class="poster-title">
                <small>CINEVERSE ORIGINAL</small><strong><?= e($movie['title']) ?></strong>
            </div>
            <span class="poster-hover"><?= icon('play', 26) ?></span
            ><span class="rating">★ <?= e($movie['rating']) ?><small>/10</small></span>
        </div></a
    >
    <div class="movie-info">
        <span class="movie-genre"><?= e($movie['genre']) ?></span>
        <h3><a href="<?= e(url('detail', ['id' => $movie['id']])) ?>"><?= e($movie['title']) ?></a></h3>
        <div class="movie-duration">
            <?= icon('clock', 14) ?> <?= (int) $movie[ 'duration' ] ?> phút <span>•</span> <?= e($movie['age'] === 'P' ? 'Mọi lứa tuổi' : substr($movie['age'], 1) . '+') ?>
        </div>
        <a class="button <?= $movie['status'] === 'now' ? 'primary' : 'ghost' ?>" href="<?= e(url('detail', ['id' => $movie['id']])) ?>"
            ><?= icon('ticket', 17) ?> <?= $movie['status'] === 'now' ? 'Đặt vé ngay' : 'Xem thông tin' ?> <?= icon('arrow', 15) ?></a
        >
    </div>
</article>
