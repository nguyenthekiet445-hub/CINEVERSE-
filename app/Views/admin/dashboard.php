<div class="section-head">
    <div>
        <h2 style="margin: 0">Chào mừng trở lại 👋</h2>
        <p class="muted" style="margin: 5px 0">Hoạt động đặt vé và doanh thu của Cineverse.</p>
    </div>
    <a class="button" href="<?= e(url('movies')) ?>">＋ Đặt vé kiểm thử</a>
</div>
<?php view_partial('stats', compact('statistics')); ?>
<div class="two">
    <section class="panel">
        <div class="section-head">
            <h3>Doanh thu 7 ngày gần đây</h3>
            <span class="badge">VNĐ</span>
        </div>

        <div class="chart" role="img" aria-label="Doanh thu 7 ngày">
            <?php foreach ( $daily as $date => $total ): ?>
            <div class="bar-wrap">
                <small><?= money($total) ?></small>
                <div class="bar" style="height: <?= round(($total / $maximum) * 165) ?>px"></div>
                <small><?= date('d/m', strtotime($date)) ?></small>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="panel">
        <h3>Phim bán chạy</h3>
        <?php foreach (array_slice($ranking, 0, 5) as $index => $item): ?>
        <div class="combo">
            <span class="link">0<?= $index + 1 ?></span>
            <div style="flex: 1">
                <b><?= e($item['movie']['title']) ?></b>
                <div class="muted"><?= e($item['movie']['genre']) ?></div>
            </div>
            <strong><?= $item[ 'count' ] ?> vé</strong>
        </div>
        <?php endforeach; ?>
    </section>
</div>
<section class="panel" style="margin-top: 25px">
    <div class="section-head">
        <h3>Đơn đặt vé gần đây</h3>
        <a class="link" href="<?= e(url('admin/bookings')) ?>">Xem tất cả →</a>
    </div>
    <?php view_partial('booking-table', [ 'rows' => array_slice($bookings, 0, 6), ]); ?>
</section>
