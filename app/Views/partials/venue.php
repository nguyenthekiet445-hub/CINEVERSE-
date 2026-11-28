<article class="venue-card <?= ['lavender', 'mint', 'peach'][$cinema['id']] ?? 'lavender' ?>">
    <div class="venue-art" aria-hidden="true">
        <div class="venue-building"><i></i><i></i><i></i><span>CINEVERSE</span></div>
        <span class="venue-orb"></span>
    </div>
    <div class="venue-copy">
        <span class="eyebrow"><?= (int) $cinema[ 'id' ] === 2 ? 'ĐÀ NẴNG' : 'TP. HỒ CHÍ MINH' ?></span>
        <h3><?= e(str_replace('Cineverse ', '', $cinema['name'])) ?></h3>
        <p>2D phụ đề · Ghế thường & VIP</p>
        <a class="text-link" href="<?= e(url('search', ['cinema' => $cinema['id']])) ?>">Chọn phim tại rạp <?= icon('arrow', 16) ?></a>
    </div>
</article>
