<img alt="" class="hero-art" fetchpriority="high" src="<?= e(poster($movie)) ?>" />
<div class="hero-wash"></div>
<div class="hero-copy">
    <span class="spotlight-label"><i></i> TIÊU ĐIỂM TUẦN NÀY</span>
    <div class="hero-meta">
        <span class="badge"><?= e($movie['age']) ?></span><span><?= e($movie['genre']) ?></span><span>•</span
        ><span><?= (int) $movie['duration'] ?> phút</span>
    </div>
    <h2><?= e($movie['title']) ?></h2>
    <p><?= e(explode('. ', $movie['description'])[0]) ?>.</p>
    <div class="hero-actions">
        <a class="button hero-book" href="<?= e(url('detail', ['id' => $movie['id']])) ?>"
            ><svg
                aria-hidden="true"
                fill="none"
                height="18"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.7"
                viewbox="0 0 24 24"
                width="18"
            >
                <path d="M4 5h16v4a3 3 0 0 0 0 6v4H4v-4a3 3 0 0 0 0-6V5Z"></path>
                <path d="M15 5v3m0 3v2m0 3v3"></path>
            </svg>
            Đặt vé ngay
            <svg
                aria-hidden="true"
                fill="none"
                height="17"
                stroke="currentColor"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.7"
                viewbox="0 0 24 24"
                width="17"
            >
                <path d="M4 12h16m-6-6 6 6-6 6"></path></svg
        ></a>
        <a class="hero-play" href="<?= e(url('detail', ['id' => $movie['id']])) ?>">▷ Xem trailer</a>
    </div>
    <div class="hero-caption">
        <span>★ <?= e($movie['rating']) ?><small>/10 đánh giá mẫu</small></span
        ><i></i><span>2D <small>Phụ đề Việt</small></span>
    </div>
</div>
<div aria-hidden="true" class="hero-visual">
    <div class="orb orb-one"></div>
    <div class="orb orb-two"></div>
    <div class="depth-poster" data-tilt="8">
        <img alt="" src="<?= e(poster($movie)) ?>" />
        <div><small>CINEVERSE SELECTION</small><b><?= e($movie['title']) ?></b></div>
    </div>
    <div class="floating-score">
        <span>★</span>
        <div>
            <b><?= e($movie['rating']) ?><small>/10</small></b
            ><small>Đáng để trải nghiệm</small>
        </div>
    </div>
    <div class="floating-ticket">
        <svg
            aria-hidden="true"
            fill="none"
            height="22"
            stroke="currentColor"
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="1.7"
            viewbox="0 0 24 24"
            width="22"
        >
            <path d="M4 5h16v4a3 3 0 0 0 0 6v4H4v-4a3 3 0 0 0 0-6V5Z"></path>
            <path d="M15 5v3m0 3v2m0 3v3"></path>
        </svg>
        <div><b>Ghế đẹp đang chờ</b><small>Từ 85.000đ / vé</small></div>
        <span>↗</span>
    </div>
</div>
