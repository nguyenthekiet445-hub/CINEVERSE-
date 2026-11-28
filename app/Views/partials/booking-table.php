<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Mã vé / Khách hàng</th>
                <th>Phim / Suất chiếu</th>
                <th>Ghế</th>
                <th>Thanh toán</th>
                <th>Trạng thái</th>
                <th>Chi tiết</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $booking): ?>
            <tr>
                <td><b><?= e($booking['id']) ?></b><br /><small><?= e($booking['name']) ?></small></td>
                <td><?= e($booking['movieTitle']) ?><br /><small><?= date_label($booking['date']) ?> · <?= e($booking['time']) ?></small></td>
                <td><?= e(implode(', ', $booking['seats'])) ?></td>
                <td><?= money($booking['total']) ?></td>
                <td>
                    <?php if ( $editable ?? false ): ?>
                    <form class="inline" method="post" action="index.php">
                        <?= action('admin.booking') ?><input
                            type="hidden"
                            name="id"
                            value="<?= e($booking['id']) ?>"
                        /><input type="hidden" name="_return" value="admin/bookings" /><select
                            name="status"
                            aria-label="Trạng thái <?= e($booking['id']) ?>"
                        >
                            <?php foreach (['Đã thanh toán', 'Đã sử dụng', 'Đã hủy'] as $status): ?>
                            <option <?= selected($booking['status'], $status) ?>><?= $status ?></option>
                            <?php endforeach; ?></select
                        ><button>Lưu</button>
                    </form>
                    <?php else: ?><span class="status <?= $booking[ 'status' ] === 'Đã hủy' ? 'cancel' : '' ?>"
                        ><?= e($booking['status']) ?></span
                    ><?php endif; ?>
                </td>
                <td><a class="button" href="<?= e(url('ticket', ['id' => $booking['id']])) ?>">Xem vé</a></td>
            </tr>
            <?php endforeach; if (!$rows): ?>
            <tr>
                <td colspan="6" class="empty">Chưa có đơn phù hợp.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
