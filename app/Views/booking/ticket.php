<div class="container profile">
    <?php page_title('Your e-ticket', 'Vé điện tử'); view_partial('ticket', compact('ticket', 'movie', 'cinemas', 'combos')); ?>
    <div class="panel">
        <h3>Thông tin người đặt</h3>
        <p><?= e($ticket['name']) ?><br /><?= e($ticket['email']) ?> · <?= e($ticket['phone']) ?></p>
        <p>
            Tiền vé: <?= money($ticket['tickets']) ?><br />Combo: <?= money($ticket['food']) ?><br />Giảm giá:
            <?= money($ticket['discount']) ?><br /><b>Tổng: <?= money($ticket['total']) ?></b>
        </p>
        <p class="muted">Vé phục vụ đồ án, không sử dụng tại rạp thật.</p>
        <a class="button primary" href="<?= e(url('ticket', ['id' => $ticket['id'], 'download' => 1])) ?>">Tải vé điện tử</a>
        <button data-print>In / lưu PDF</button>
    </div>
</div>
