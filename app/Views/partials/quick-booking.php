<form class="quick" method="get" action="index.php">
    <input type="hidden" name="page" value="detail" />
    <div class="quick-label">
        <span class="quick-icon"><?= icon('ticket', 24) ?></span>
        <div>
            <strong>Đặt vé trong tích tắc</strong><small>Chọn phim, chọn rạp. Sẵn sàng thôi!</small>
        </div>
    </div>
    <label class="quick-field"
        ><span>01 <b>Bạn muốn xem gì?</b></span
        ><select name="id" required>
            <?php foreach ( $movies as $movie ): if ($movie['status'] !== 'now') { continue; } ?>
            <option value="<?= (int) $movie['id'] ?>"><?= e($movie['title']) ?></option>
            <?php endforeach; ?>
        </select></label
    ><label class="quick-field"
        ><span>02 <b>Chọn rạp gần bạn</b></span
        ><select name="cinema">
            <?php foreach ( $cinemas as $cinema ): ?>
            <option value="<?= (int) $cinema['id'] ?>"><?= e($cinema['name']) ?></option>
            <?php endforeach; ?>
        </select></label
    ><label class="quick-field"
        ><span>03 <b>Ngày hẹn của bạn</b></span
        ><select name="date">
            <?php foreach ( dates() as $date ): ?>
            <option value="<?= e($date) ?>"><?= date_label($date) ?></option>
            <?php endforeach; ?>
        </select></label
    ><button class="primary">Tìm suất chiếu <?= icon('arrow', 18) ?></button>
</form>
