<div class="stats">
    <?php foreach (
            [
                ['Doanh thu thuần', money($statistics['revenue']), 'Từ vé và combo, sau giảm giá'],
                ['Vé đã bán', $statistics['tickets'] . ' vé', 'Không gồm đơn đã hủy'],
                ['Tổng đơn đặt', $statistics['orders'] . ' đơn', $statistics['cancelled'] . ' đơn đã hủy'],
                ['Khách hàng', $statistics['customers'] . ' người', 'Đã có đơn hợp lệ'],
            ]
            as [$label, $value, $description]
        ): ?>
    <div class="panel stat">
        <span class="muted"><?= e($label) ?></span><strong><?= e($value) ?></strong
        ><small><?= e($description) ?></small>
    </div>
    <?php endforeach; ?>
</div>
