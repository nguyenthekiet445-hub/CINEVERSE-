<form class="toolbar" method="get">
    <input type="hidden" name="page" value="admin/reports" /><label
        >Từ ngày<input type="date" name="from" value="<?= e($filters['from']) ?>" /></label
    ><label>Đến ngày<input type="date" name="to" value="<?= e($filters['to']) ?>" /></label
    ><button>Lọc báo cáo</button><button name="export" value="1">↓ Xuất CSV</button>
</form>
<p class="muted">Lọc theo ngày tạo đơn. Doanh thu không bao gồm đơn đã hủy.</p>
<?php view_partial('stats', compact('statistics')); ?>
<div class="two">
    <div class="panel">
        <h3>Doanh thu theo phim</h3>
        <?php foreach ($movies as $movie): ?>
        <div style="margin: 18px 0">
            <div class="inline" style="justify-content: space-between">
                <span><?= e($movie['title']) ?></span><span class="link"><?= money($revenues[$movie['id']]) ?></span>
            </div>
            <div style="height: 7px; background: #eee7f5; border-radius: 4px; margin-top: 7px">
                <div
                    style="
                        height: 100%;
                        background: var(--gold);
                        width: <?= round(($revenues[$movie['id']] / $maximum) * 100) ?>%;
                        border-radius: 4px;
                    "
                ></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="panel">
        <h3>Chi tiết doanh thu theo ngày</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Ngày</th>
                        <th>Đơn hợp lệ</th>
                        <th>Vé bán</th>
                        <th>Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dailyRows as $day => $stats): ?>
                    <tr>
                        <td><?= date_label($day) ?></td>
                        <td><?= $stats['orders'] ?></td>
                        <td><?= $stats[ 'tickets' ] ?></td>
                        <td><?= money($stats['revenue']) ?></td>
                    </tr>
                    <?php endforeach; if (!$dailyRows): ?>
                    <tr>
                        <td colspan="4">Chưa có dữ liệu trong khoảng ngày này.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
