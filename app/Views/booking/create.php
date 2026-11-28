<div class="container">
    <?php page_title( 'Your movie night', 'Đặt vé xem phim'); ?>
    <div class="booking-service-bar">
        <a href="<?= e(url('detail', ['id' => $movie['id']])) ?>">← Đổi suất chiếu</a
        ><span>Hoàn tất trước <?= date('H:i:s', $draft['expires']) ?> · phiên 8 phút</span>
    </div>
    <div class="steps">
        <span class="<?= $step === 1 ? 'link' : '' ?>">01. Chọn ghế</span><span>—</span
        ><span class="<?= $step === 2 ? 'link' : '' ?>">02. Bắp & nước</span><span>—</span
        ><span class="<?= $step === 3 ? 'link' : '' ?>">03. Thanh toán</span>
    </div>
    <div class="booking">
        <section class="panel">
            <form method="post" action="index.php" id="booking-form">
                <?= action('booking.' . [1 => 'seats', 2 => 'combos', 3 => 'checkout'][$step]) ?><input type="hidden" name="_return" value="booking" /><input
                    type="hidden"
                    name="nonce"
                    value="<?= e($draft['nonce']) ?>"
                />
                <?php if ( $step === 1 ): ?>
                <div class="section-head">
                    <h2 style="font-size: 22px">Chọn chỗ ngồi yêu thích</h2>
                    <small><?= room_label($movie['id']) ?> · Tối đa 8 ghế</small>
                </div>
                <div class="seat-assistant">
                    <div>
                        <b>Chọn ghế tự động</b><small>Ưu tiên ghế liền nhau ở trung tâm.</small>
                    </div>
                    <label
                        >Số vé<select name="count">
                            <?php for ( $n = 1; $n <= 5; $n++ ): ?>
                            <option value="<?= $n ?>" <?= selected($n, 2) ?>>
                                <?= $n ?> vé
                            </option>
                            <?php endfor; ?>
                        </select></label
                    ><button name="operation" value="auto" formnovalidate>Chọn giúp tôi</button>
                </div>
                <div class="screen">MÀN HÌNH</div>
                <div class="seats">
                    <?php foreach ( str_split('ABCDEFGH') as $row ): ?><span class="row-label"><?= $row ?></span
                    ><?php for ($number = 1; $number <= 10; $number++): $seat = $row . $number; $disabled = in_array($seat, $taken, true); ?><label
                        class="seat php-seat <?= str_contains('DEF', $row) ? 'vip' : '' ?> <?= $disabled ? 'is-taken' : '' ?>"
                        ><input
                            type="checkbox"
                            name="seats[]"
                            value="<?= e($seat) ?>"
                            <?= in_array($seat, $draft['seats'], true) ? 'checked' : '' ?>
                            <?= $disabled ? 'disabled' : '' ?>
                            aria-label="Ghế <?= e($seat) ?>"
                        /><span><?= e($seat) ?></span></label
                    ><?php endfor;endforeach; ?>
                </div>
                <div class="legend">
                    <span>□ Thường · 85k</span><span>□ VIP · 110k</span><span>■ Đã đặt</span
                    ><span class="link">■ Đang chọn</span>
                </div>
                <p class="muted">Hàng D, E, F là ghế VIP. Giá đã gồm thuế.</p>
                <?php elseif ( $step === 2 ): ?>
                <h2>Thêm vị cho buổi xem phim</h2>
                <p class="muted">Chọn combo yêu thích hoặc tiếp tục để bỏ qua.</p>
                <?php foreach ( $combos as $index => $combo ): ?>
                <div class="combo">
                    <div>
                        <span style="font-size: 30px"><?= ['🍿', '🥤', '🎬'][ $index ] ?></span>
                        <h3><?= e($combo['name']) ?></h3>
                        <small><?= e($combo['description']) ?></small>
                        <div class="link"><?= money($combo['price']) ?></div>
                    </div>
                    <label
                        >Số lượng<input
                            type="number"
                            name="combos[]"
                            min="0"
                            max="10"
                            value="<?= (int) $draft[ 'combos' ][$index] ?>"
                            required
                    /></label>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <h2>Xác nhận & thanh toán</h2>
                <div class="notice">
                    Thanh toán mô phỏng phục vụ đồ án. Không chuyển tiền hoặc nhập thông tin ngân
                    hàng.
                </div>
                <h3>Thông tin người đặt</h3>
                <p>
                    <?= e($currentUser['name']) ?><br /><span class="muted"
                        ><?= e($currentUser['email']) ?> · <?= e($currentUser['phone']) ?></span
                    >
                </p>
                <label>Mã ưu đãi</label>
                <div class="inline" style="flex-wrap: nowrap">
                    <input name="code" placeholder="Nhập CINE10" value="<?= e($draft['code']) ?>" /><button
                        name="operation"
                        value="promo"
                        formnovalidate
                    >
                        Áp dụng
                    </button>
                </div>
                <hr />
                <h3>Phương thức thanh toán (mô phỏng)</h3>
                <label class="panel"
                    ><input type="radio" name="payment" value="demo" checked /> Ví điện tử demo ·
                    Không trừ tiền</label
                ><label class="panel"
                    ><input type="radio" name="payment" value="card-demo" /> Thẻ nội địa demo ·
                    Không nhập số thẻ</label
                ><label
                    ><input name="agree" value="1" type="checkbox" required /> Tôi đã kiểm tra thông
                    tin và đồng ý
                    <a class="link" href="<?= e(url('help')) ?>">quy định đặt vé</a>.</label
                ><?php endif; ?>
                <div class="php-submit">
                    <button class="primary" name="operation" value="continue">
                        <?= $step === 3 ? 'Xác nhận thanh toán mô phỏng' : 'Tiếp tục →' ?>
                    </button>
                </div>
            </form>
            <?php if ($step > 1): ?>
            <form method="post" action="index.php" style="margin-top: 12px">
                <?= action('booking.back') ?><input type="hidden" name="_return" value="booking" /><input
                    type="hidden"
                    name="nonce"
                    value="<?= e($draft['nonce']) ?>"
                /><button class="ghost">← Quay lại</button>
            </form>
            <?php endif; ?>
        </section>
        <aside class="panel summary">
            <div class="summary-film">
                <img src="<?= e(poster($movie)) ?>" alt="<?= e($movie['title']) ?>" /><span
                    ><small>TẤM VÉ CHO CÂU CHUYỆN MỚI</small><b>Thông tin đặt vé</b
                    ><span class="status"><?= e($movie['age']) ?> · 2D phụ đề</span></span
                >
            </div>
            <h3><?= e($movie['title']) ?></h3>
            <p class="muted">
                <?= e($cinemas[$draft['cinema']]['name'] ?? '') ?><br /><?= date_label($draft['date']) ?> · <?= e($draft['time']) ?> · <?= room_label($movie['id']) ?>
            </p>
            <hr />
            <p>Ghế: <b class="link"><?= e(implode(', ', $draft['seats']) ?: 'Chưa chọn') ?></b></p>
            <?php foreach ( ['tickets' => 'Tiền vé', 'food' => 'Combo', 'discount' => 'Giảm giá'] as $key => $label ): ?>
            <div class="inline" style="justify-content: space-between">
                <span class="muted"><?= $label ?></span><span><?= ($key === 'discount' ? '− ' : '') . money($totals[$key]) ?></span>
            </div>
            <?php endforeach; ?>
            <hr />
            <small>Tổng thanh toán</small>
            <div class="price"><?= money($totals['total']) ?></div>
            <p class="muted" style="font-size: 11px">Giá đã bao gồm VAT · Thanh toán mô phỏng</p>
            <button
                class="primary"
                type="submit"
                form="booking-form"
                name="operation"
                value="continue"
            >
                <?= $step === 3 ? 'Xác nhận thanh toán' : 'Tiếp tục →' ?>
            </button>
            <p class="muted" style="font-size: 11px">
                Tổng tiền cập nhật sau khi gửi bước chọn ghế/combo.
            </p>
        </aside>
    </div>
</div>
