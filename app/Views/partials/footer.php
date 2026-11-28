<footer>
    <div class="container footer-grid">
        <div class="footer-brand">
            <span class="logo"
                ><span class="brand-mark"
                    ><svg width="25" height="25" viewBox="0 0 28 28" fill="none" aria-hidden="true">
                        <path
                            d="m17 4-10 6v8l10 6 7-4V8l-7-4Z"
                            stroke="currentColor"
                            stroke-width="2.7"
                        />
                        <path d="m13 10 7 4-7 4v-8Z" fill="currentColor" /></svg
                ></span>
                CINE<span>VERSE</span><small>CINEMA & MORE</small></span
            >
            <p>Phim hay. Cuộc hẹn đẹp.<br />Mỗi lần xem, một câu chuyện mới.</p>
            <span class="footer-signature">YOUR MOVIE COMPANION ✦</span>
        </div>
        <div>
            <h4>Khám phá</h4>
            <a href="<?= e(url('movies')) ?>">Phim đang chiếu</a
            ><a href="<?= e(url('movies', ['status' => 'soon'])) ?>">Phim sắp ra mắt</a
            ><a href="<?= e(url('cinemas')) ?>">Rạp & tiện ích</a
            ><a href="<?= e(url('offers')) ?>">Ưu đãi & combo</a>
        </div>
        <div>
            <h4>Dành cho bạn</h4>
            <a href="<?= e(url('account')) ?>">Tài khoản cá nhân</a
            ><a href="<?= e(url('history')) ?>">Lịch sử đặt vé</a
            ><a href="<?= e(url('favorites')) ?>">Phim yêu thích</a
            ><a href="<?= e(url('help')) ?>">Hướng dẫn đặt vé</a
            ><a href="<?= e(url('help')) ?>">Quy định sử dụng</a>
        </div>
        <div class="footer-end">
            <h4>Hẹn bạn ở câu chuyện tiếp theo.</h4>
            <p>Chọn một bộ phim phù hợp với tâm trạng.<br />Phần còn lại, để Cineverse giúp bạn.</p>
            <a class="button primary" href="<?= e(url('search')) ?>"
                >Tìm phim cho bạn
                <svg
                    width="16"
                    height="16"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <path d="M4 12h16m-6-6 6 6-6 6" /></svg></a
            ><small>PHP thuần MVC · Giao dịch mô phỏng</small>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>© <?= date('Y') ?> Cineverse. Dự án giao diện học tập.</span
        ><span>Designed for your next movie night.</span
        ><a href="<?= e(url('home')) ?>">Trở về đầu trang ↑</a>
    </div>
</footer>
