<div class="container">
    <div class="page-title"><span class="eyebrow">CINEVERSE • MOVIE DETAIL</span></div>
    <div class="breadcrumbs">
        <a href="<?= e(url()) ?>">Trang chủ</a> / <a href="<?= e(url('movies')) ?>">Phim</a> /
        <?= e($movie['title']) ?>
    </div>
    <div class="details">
        <div>
            <div class="poster">
                <img src="<?= e(poster($movie)) ?>" alt="<?= e($movie['title']) ?>" /><span class="badge"
                    ><?= e($movie['age']) ?></span
                >
            </div>
            <a
                class="button"
                style="width: 100%; margin-top: 15px"
                href="https://www.youtube.com/@WarnerBrosPictures/videos"
                target="_blank"
                rel="noopener"
                >▷ Xem trailer tham khảo</a
            >
        </div>
        <div>
            <span class="eyebrow"><?= $movie[ 'status' ] === 'now' ? 'Đang chiếu' : 'Sắp chiếu' ?></span>
            <h1 style="margin: 12px 0"><?= e($movie['title']) ?></h1>
            <div class="inline">
                <span class="badge"><?= e($movie['age']) ?></span
                ><span class="link">★ <?= e($movie['rating']) ?>/10</span
                ><small><?= (int) $movie[ 'duration' ] ?> phút · 2D · Phụ đề Việt</small>
            </div>
            <div class="info-list">
                <span class="muted">Thể loại</span><span><?= e($movie['genre']) ?></span
                ><span class="muted">Đạo diễn</span><span><?= e($movie['director']) ?></span
                ><span class="muted">Ngôn ngữ</span><span>Phụ đề / Lồng tiếng Việt</span
                ><span class="muted">Phân loại</span><span><?= $movie[ 'age' ] === 'P' ? 'Phù hợp mọi lứa tuổi' : 'Dành cho khán giả từ ' . e(substr($movie['age'], 1)) . ' tuổi' ?></span>
            </div>
            <h3>Nội dung phim</h3>
            <p class="muted"><?= e($movie['description']) ?></p>
            <form method="post" action="index.php">
                <?= action('favorite.toggle') ?><input type="hidden" name="id" value="<?= (int) $movie[ 'id' ] ?>" /><input
                    type="hidden"
                    name="_return"
                    value="favorites"
                /><button class="ghost">♡ Lưu / bỏ lưu phim yêu thích</button>
            </form>
            <p class="notice">
                Phim và lịch chiếu là dữ liệu minh họa cho đồ án. Poster được thiết kế riêng.
            </p>
        </div>
    </div>
    <?php if ( $movie['status'] === 'now' ): ?>
    <section class="section">
        <div class="section-head">
            <h2>Lịch chiếu</h2>
            <span class="muted">Chọn ngày và giờ phù hợp</span>
        </div>
        <div class="days">
            <?php foreach ( dates() as $index => $date ): ?><a class="button <?= $selectedDate === $date ? 'selected' : '' ?>" href="<?= e(url('detail', ['id' => $movie['id'], 'date' => $date] + (isset($_GET['cinema']) ? ['cinema' => $_GET['cinema']] : []))) ?>"
                ><?= $index === 0 ? 'Hôm nay' : date('D', strtotime($date)) ?><br /><?= date('d/m', strtotime($date)) ?></a
            ><?php endforeach; ?>
        </div>
        <?php foreach ($cinemas as $cinema):
                
                    if (
                        !in_array((int) $cinema['id'], $movie['cinemas'], true) ||
                        (isset($_GET['cinema']) && (int) $_GET['cinema'] !== (int) $cinema['id'])
                    ) {
                        continue;
                    }
                    $slots = $showtimes[(int)$cinema['id']] ?? [];
                    ?>
        <div class="showtime">
            <div class="showtime-heading">
                <div>
                    <h3><?= icon('pin', 19) ?> <?= e($cinema['name']) ?></h3>
                    <p class="muted"><?= (int) $cinema['id'] === 2 ? 'Đà Nẵng' : 'TP. Hồ Chí Minh' ?> · <?= room_label($movie['id']) ?> · 2D phụ đề Việt</p>
                </div>
                <span class="status">Ghế thường & VIP</span>
            </div>
            <div class="inline">
                <?php foreach ($slots as $time): $key = $movie['id'] . '|' . $cinema['id'] . '|' . $selectedDate . '|' . $time; ?><a class="button ghost" href="<?= e(url('booking', [ 'id' => $movie['id'], 'cinema' => $cinema['id'], 'date' => $selectedDate, 'time' => $time, ])) ?>"
                    ><?= e($time) ?><br /><small><?= 80 - count($occupied[$key] ?? []) ?> ghế · từ 85.000đ</small></a
                ><?php endforeach; if (!$slots): ?><span class="muted"
                    >Không còn suất chiếu. Hãy chọn ngày khác.</span
                ><?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </section>
    <?php else: ?>
    <div class="notice">Phim sắp ra mắt. Lịch chiếu sẽ được mở sau.</div>
    <?php endif; ?>
</div>
