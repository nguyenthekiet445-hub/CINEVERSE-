<div class="container">
    <div class="success">
        <div class="check">✓</div>
        <span class="eyebrow">Booking confirmed</span>
        <h1>Đặt vé thành công!</h1>
        <p class="muted">Vé đã được lưu trong tài khoản của bạn. Chúc bạn xem phim vui vẻ.</p>
    </div>
    <?php view_partial( 'ticket', compact('ticket', 'movie', 'cinemas', 'combos')); ?>
    <div class="inline" style="justify-content: center">
        <a class="button primary" href="<?= e(url('history')) ?>">Xem vé của tôi</a
        ><a class="button ghost" href="<?= e(url('movies')) ?>">Tiếp tục khám phá</a>
    </div>
</div>
