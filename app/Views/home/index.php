<div class="container home-content">
    <section class="discovery-intro">
        <div>
            <span class="intro-kicker"><i></i> ĐIỆN ẢNH THEO CÁCH CỦA BẠN</span>
            <h1>
                Một chiếc vé.<br /><span>Vạn cảm xúc.</span
                ><svg aria-hidden="true" viewbox="0 0 55 55">
                    <path
                        d="M28 3v17M28 35v17M3 28h17M35 28h17M10 10l12 12M35 35l12 12M10 47l12-12M35 22l12-12"
                    ></path>
                </svg>
            </h1>
        </div>
        <div class="intro-side">
            <p>
                Phim hay, ghế đẹp và những cuộc hẹn đáng nhớ.<br />Khám phá câu chuyện dành riêng
                cho bạn hôm nay.
            </p>
            <div>
                <span class="mini-avatars"><i>◕</i><i>◔</i><i>◕</i></span
                ><span
                    ><b><?= count(array_filter($movies, fn($movie) => $movie['status'] === 'now')) ?> phim đang chiếu</b
                    ><small>Chọn một trải nghiệm mới →</small></span
                >
            </div>
        </div>
    </section>
    <div class="discovery-layout">
        <section class="hero premium-hero" id="cinema-hero">
            <?php foreach ( array_slice($movies, 0, 3) as $index => $movie ): ?>
            <div class="php-hero-slide" <?= $index ? 'hidden' : '' ?>><?php view_partial( 'hero-slide', compact('movie')); ?></div>
            <?php endforeach; ?>
            <div class="slider-tools">
                <button type="button" data-hero-prev aria-label="Banner trước">‹</button
                ><span class="slider-counter">01</span
                ><button type="button" data-hero-next aria-label="Banner tiếp theo">›</button
                ><button type="button" data-hero-pause aria-label="Tạm dừng">Ⅱ</button>
            </div>
        </section>
        <aside class="discovery-aside">
            <div class="aside-heading"><span class="tiny-pill">MOVIE MOOD</span><span>✧</span></div>
            <h2>Hôm nay,<br />bạn có hẹn<br />với <em>điện ảnh.</em></h2>
            <p>Một chút phiêu lưu hay một câu chuyện thật dịu dàng?</p>
            <div class="mood-links">
                <a class="mood-chip action" href="index.php?page=movies&amp;genre=Hành động"
                    ><span>✦</span>Hành động</a
                ><a class="mood-chip romance" href="index.php?page=movies&amp;genre=Tình cảm"
                    ><span>♡</span>Tình cảm</a
                ><a class="mood-chip animation" href="index.php?page=movies&amp;genre=Hoạt hình"
                    ><span>✿</span>Hoạt hình</a
                ><a
                    class="mood-chip scifi"
                    href="index.php?page=movies&amp;genre=Khoa học viễn tưởng"
                    ><span>✧</span>Viễn tưởng</a
                >
            </div>
            <a class="aside-watchlist" href="<?= e(url('favorites')) ?>"
                ><span>♡</span>
                <div><b>Wishlist của riêng bạn</b><small>Lưu phim hay, hẹn xem sau.</small></div>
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
            <div aria-hidden="true" class="aside-decoration">✦</div>
        </aside>
    </div>
    <?php view_partial('quick-booking', compact('movies', 'cinemas')); ?>
    <section class="section now-section">
        <div class="section-head">
            <div>
                <span class="eyebrow">NOW SHOWING</span>
                <h2>Màn ảnh đang gọi tên bạn</h2>
            </div>
            <a class="text-link" href="<?= e(url('movies')) ?>"
                >Tất cả phim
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
        </div>
        <div class="listing-tabs">
            <div class="tabs">
                <a class="active" href="<?= e(url('movies')) ?>"
                    >Đang chiếu <span><?= count(array_filter($movies, fn($movie) => $movie['status'] === 'now')) ?></span></a
                ><a href="<?= e(url('movies', ['status' => 'soon'])) ?>">Sắp ra mắt <span><?= count(array_filter($movies, fn($movie) => $movie['status'] === 'soon')) ?></span></a>
            </div>
            <span class="listing-note"
                ><svg
                    aria-hidden="true"
                    fill="none"
                    height="16"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.7"
                    viewbox="0 0 24 24"
                    width="16"
                >
                    <rect height="16" rx="3" width="18" x="3" y="5"></rect>
                    <path d="M7 3v4m10-4v4M3 11h18"></path>
                </svg>
                Lên lịch cho một buổi xem phim</span
            >
        </div>
        <div
            aria-label="Phim đang chiếu, cuộn ngang để xem thêm"
            class="film-rail"
            id="home-film-rail"
            tabindex="0"
        >
            <?php foreach ( $movies as $movie ): if ($movie['status'] !== 'now') { continue; } view_partial('movie-card', compact('movie')); endforeach; ?>
        </div>
        <div class="film-rail-bottom">
            <small>Vuốt để tìm bộ phim tiếp theo của bạn</small>
            <div>
                <button
                    aria-label="Danh sách phim trước"
                    data-rail-direction="-1"
                    data-rail-prev=""
                >
                    ‹</button
                ><span>KHÁM PHÁ TIẾP</span
                ><button
                    aria-label="Danh sách phim tiếp theo"
                    data-rail-direction="1"
                    data-rail-next=""
                >
                    ›
                </button>
            </div>
        </div>
    </section>
    <section class="genre-explorer">
        <div>
            <span class="eyebrow">FIND YOUR MOOD</span>
            <h2>Cảm xúc nào cho hôm nay?</h2>
        </div>
        <div class="genre-list">
            <a class="genre-tile action" href="index.php?page=movies&amp;genre=Hành động"
                ><span>✦</span><b>Hành động</b
                ><svg
                    aria-hidden="true"
                    fill="none"
                    height="14"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.7"
                    viewbox="0 0 24 24"
                    width="14"
                >
                    <path d="M4 12h16m-6-6 6 6-6 6"></path></svg></a
            ><a class="genre-tile romance" href="index.php?page=movies&amp;genre=Tình cảm"
                ><span>♡</span><b>Tình cảm</b
                ><svg
                    aria-hidden="true"
                    fill="none"
                    height="14"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.7"
                    viewbox="0 0 24 24"
                    width="14"
                >
                    <path d="M4 12h16m-6-6 6 6-6 6"></path></svg></a
            ><a class="genre-tile animation" href="index.php?page=movies&amp;genre=Hoạt hình"
                ><span>✿</span><b>Hoạt hình</b
                ><svg
                    aria-hidden="true"
                    fill="none"
                    height="14"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.7"
                    viewbox="0 0 24 24"
                    width="14"
                >
                    <path d="M4 12h16m-6-6 6 6-6 6"></path></svg></a
            ><a class="genre-tile scifi" href="index.php?page=movies&amp;genre=Khoa học viễn tưởng"
                ><span>✧</span><b>Khoa học viễn tưởng</b
                ><svg
                    aria-hidden="true"
                    fill="none"
                    height="14"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.7"
                    viewbox="0 0 24 24"
                    width="14"
                >
                    <path d="M4 12h16m-6-6 6 6-6 6"></path></svg></a
            ><a class="genre-tile adventure" href="index.php?page=movies&amp;genre=Phiêu lưu"
                ><span>⌁</span><b>Phiêu lưu</b
                ><svg
                    aria-hidden="true"
                    fill="none"
                    height="14"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.7"
                    viewbox="0 0 24 24"
                    width="14"
                >
                    <path d="M4 12h16m-6-6 6 6-6 6"></path></svg
            ></a>
        </div>
    </section>
    <section class="section offers-section">
        <div class="section-head">
            <div>
                <span class="eyebrow">A LITTLE EXTRA JOY</span>
                <h2>Thêm ưu đãi, thêm niềm vui</h2>
            </div>
            <a class="text-link" href="<?= e(url('offers')) ?>"
                >Xem ưu đãi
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
        </div>
        <div class="offers">
            <article class="offer offer-welcome" data-tilt="4">
                <span class="offer-label">LẦN ĐẦU, THẬT VUI</span>
                <h3>Chào bạn mới.<br />Giảm ngay <em>10%.</em></h3>
                <p>Nhập CINE10 khi đặt vé.<br />Giảm tối đa 50.000đ mỗi đơn.</p>
                <div aria-hidden="true" class="coupon-model">
                    <span>YOUR FIRST MOVIE</span><b>10<small>%</small></b
                    ><i>CINE10</i>
                </div>
                <button data-copy-code="CINE10">
                    Lấy mã ưu đãi
                    <svg
                        aria-hidden="true"
                        fill="none"
                        height="16"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.7"
                        viewbox="0 0 24 24"
                        width="16"
                    >
                        <path d="M4 12h16m-6-6 6 6-6 6"></path>
                    </svg>
                </button>
            </article>
            <article class="offer offer-solo" data-tilt="4">
                <span class="offer-label">SOLO NIGHT</span>
                <h3>Một mình,<br />vẫn thật <em>chill.</em></h3>
                <p>1 bắp lớn + 1 nước ngọt.<br />Thêm vị cho bộ phim của bạn.</p>
                <div aria-hidden="true" class="popcorn-model">
                    <i>● ● ●</i><span>POP<br />CORN</span><b></b>
                </div>
                <a class="button ghost" href="<?= e(url('movies')) ?>"
                    >Combo từ 69.000đ
                    <svg
                        aria-hidden="true"
                        fill="none"
                        height="16"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.7"
                        viewbox="0 0 24 24"
                        width="16"
                    >
                        <path d="M4 12h16m-6-6 6 6-6 6"></path></svg
                ></a>
            </article>
            <article class="offer offer-couple" data-tilt="4">
                <span class="offer-label">SWEET TOGETHER</span>
                <h3>Hai người.<br />Gấp đôi <em>cảm xúc.</em></h3>
                <p>1 bắp lớn + 2 nước ngọt.<br />Cuộc hẹn ngọt ngào từ 99.000đ.</p>
                <div aria-hidden="true" class="love-model">♡<span>2</span></div>
                <a class="button ghost" href="<?= e(url('movies')) ?>"
                    >Chọn phim hẹn hò
                    <svg
                        aria-hidden="true"
                        fill="none"
                        height="16"
                        stroke="currentColor"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="1.7"
                        viewbox="0 0 24 24"
                        width="16"
                    >
                        <path d="M4 12h16m-6-6 6 6-6 6"></path></svg
                ></a>
            </article>
        </div>
    </section>
    <section class="experience-bento">
        <div class="bento-intro">
            <span class="eyebrow">MADE FOR YOUR MOVIE NIGHT</span>
            <h2>Đặt vé dễ hơn.<br />Trải nghiệm trọn vẹn hơn.</h2>
            <p>Từ lúc chọn phim đến khi có vé trong tay,<br />mọi thứ đều ở cùng một nơi.</p>
            <a class="text-link" href="<?= e(url('help')) ?>"
                >Cách đặt vé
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
        </div>
        <a class="bento-card bento-ticket" data-tilt="6" href="<?= e(url('movies')) ?>"
            ><div aria-hidden="true" class="ticket-model">
                <span>YOUR NEXT STORY</span
                ><svg
                    aria-hidden="true"
                    fill="none"
                    height="45"
                    stroke="currentColor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.7"
                    viewbox="0 0 24 24"
                    width="45"
                >
                    <path d="M4 5h16v4a3 3 0 0 0 0 6v4H4v-4a3 3 0 0 0 0-6V5Z"></path>
                    <path d="M15 5v3m0 3v2m0 3v3"></path></svg
                ><b>LET'S GO!</b><small>CINEVERSE / 2D</small>
            </div>
            <div>
                <span class="feature-number">01</span>
                <h3>Ghế đẹp. Trong tầm tay.</h3>
                <p>Chọn ghế theo ý thích, thêm combo<br />và xác nhận vé chỉ trong vài bước.</p>
                <span class="round-arrow">↗</span>
            </div></a
        >
        <a class="bento-card bento-pocket" data-tilt="6" href="<?= e(url('history')) ?>"
            ><div aria-hidden="true" class="phone-model">
                <i></i><span>MY TICKET</span>
                <div>✓</div>
                <small>YOUR MOVIE NIGHT</small><b>READY TO GO.</b>
            </div>
            <div>
                <span class="feature-number">02</span>
                <h3>Vé luôn ở bên bạn.</h3>
                <p>Xem lại lịch sử, tải vé điện tử<br />hoặc lưu PDF để tiện theo dõi.</p>
                <span class="round-arrow">↗</span>
            </div></a
        >
    </section>
    <section class="section upcoming-section">
        <div class="section-head">
            <div>
                <span class="eyebrow">COMING SOON</span>
                <h2>Những câu chuyện sắp bắt đầu</h2>
            </div>
            <a class="text-link" href="<?= e(url('movies', ['status' => 'soon'])) ?>"
                >Phim sắp chiếu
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
        </div>
        <div class="coming-grid">
            <?php foreach ( $movies as $movie ): if ($movie['status'] !== 'soon') { continue; } ?><a class="coming-card" href="<?= e(url('detail', ['id' => $movie['id']])) ?>"
                ><img src="<?= e(poster($movie)) ?>" alt="<?= e($movie['title']) ?>" loading="lazy" />
                <div>
                    <span class="tiny-pill">SẮP RA MẮT</span>
                    <h3><?= e($movie['title']) ?></h3>
                    <p><?= e($movie['genre']) ?> · <?= (int) $movie[ 'duration' ] ?> phút</p>
                    <span class="text-link">Xem thông tin →</span>
                </div></a
            ><?php endforeach; ?>
        </div>
    </section>
    <section class="cinema-section">
        <div class="section-head">
            <div>
                <span class="eyebrow">YOUR NEXT DESTINATION</span>
                <h2>Chọn điểm hẹn điện ảnh</h2>
            </div>
            <a class="text-link" href="<?= e(url('cinemas')) ?>"
                >Khám phá rạp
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
        </div>
        <div class="venue-grid"><?php foreach ( $cinemas as $cinema ) { view_partial('venue', compact('cinema')); } ?></div>
    </section>
    <section class="membership">
        <div>
            <span class="eyebrow">HELLO, CINEVERSE MEMBER</span>
            <h2>Những cuộc hẹn hay<br />bắt đầu từ <em>đây.</em></h2>
            <p>
                Tạo tài khoản, lưu phim yêu thích và quản lý<br />những trải nghiệm điện ảnh của
                riêng mình.
            </p>
            <a class="button primary" href="<?= e(url('register')) ?>"
                >Trở thành thành viên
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
        </div>
        <div class="member-scene" data-tilt="7">
            <span class="member-orbit"></span>
            <div class="membership-card">
                <div>
                    <span class="logo"
                        ><span class="brand-mark"
                            ><svg
                                aria-hidden="true"
                                fill="none"
                                height="25"
                                viewbox="0 0 28 28"
                                width="25"
                            >
                                <path
                                    d="m17 4-10 6v8l10 6 7-4V8l-7-4Z"
                                    stroke="currentColor"
                                    stroke-width="2.7"
                                ></path>
                                <path d="m13 10 7 4-7 4v-8Z" fill="currentColor"></path></svg
                        ></span>
                        CINE<span>VERSE</span><small>CINEMA &amp; MORE</small></span
                    ><span>MEMBER</span>
                </div>
                <span class="member-chip"></span>
                <p>YOUR NEXT STORY<br /><b>STARTS HERE.</b></p>
                <small>CINEVERSE / YOUR MOVIE COMPANION</small>
            </div>
            <span class="member-star">✦</span>
        </div>
    </section>
    <section class="section faq-section">
        <div>
            <span class="eyebrow">HERE TO HELP</span>
            <h2>Một vài điều nhỏ,<br />để buổi xem thật vui.</h2>
            <p class="muted">Bạn cần biết gì trước khi đặt vé?</p>
            <a class="text-link" href="<?= e(url('help')) ?>"
                >Xem hướng dẫn đầy đủ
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
        </div>
        <div class="faq-list">
            <div class="faq-item">
                <button aria-expanded="false" data-faq-toggle="">
                    Đặt vé trực tuyến cần những bước nào?<span>+</span>
                </button>
                <p>
                    Chọn phim, rạp và suất chiếu → đăng nhập → chọn ghế và combo → áp mã ưu đãi →
                    xác nhận thanh toán mô phỏng. Vé được lưu ngay trong tài khoản.
                </p>
            </div>
            <div class="faq-item">
                <button aria-expanded="false" data-faq-toggle="">
                    Tôi có thể tải hoặc in vé không?<span>+</span>
                </button>
                <p>
                    Có. Mở Vé của tôi, chọn Chi tiết vé hoặc Tải vé điện tử. File HTML có thể mở
                    offline và in/lưu PDF bằng trình duyệt.
                </p>
            </div>
            <div class="faq-item">
                <button aria-expanded="false" data-faq-toggle="">
                    Ghế và combo có mất khi tải lại trang không?<span>+</span>
                </button>
                <p>
                    Lựa chọn được lưu trong phiên PHP trong 8 phút. Ghế được chốt khi xác nhận đặt
                    vé thành công.
                </p>
            </div>
            <div class="faq-item">
                <button aria-expanded="false" data-faq-toggle="">
                    Ưu đãi dành cho thành viên mới là gì?<span>+</span>
                </button>
                <p>
                    Dùng CINE10 ở bước thanh toán để giảm 10% tổng vé và combo, tối đa 50.000đ mỗi
                    đơn trong bản demo.
                </p>
            </div>
        </div>
    </section>
</div>
