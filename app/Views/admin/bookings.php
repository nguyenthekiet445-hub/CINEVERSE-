<form class="toolbar" method="get">
    <input type="hidden" name="page" value="admin/bookings" /><input
        name="keyword"
        value="<?= e($_GET['keyword'] ?? '') ?>"
        placeholder="Tìm mã vé, khách hàng, tên phim…"
    /><select name="status">
        <option value="">Tất cả trạng thái</option>
        <?php foreach ( ['Đã thanh toán', 'Đã sử dụng', 'Đã hủy'] as $status ): ?>
        <option <?= selected($_GET['status'] ?? '', $status) ?>><?= $status ?></option>
        <?php endforeach; ?></select
    ><button>Lọc</button><button name="export" value="1">↓ Xuất CSV</button>
</form>
<div class="panel"><?php view_partial( 'booking-table', ['rows' => $rows, 'editable' => true]); ?></div>
