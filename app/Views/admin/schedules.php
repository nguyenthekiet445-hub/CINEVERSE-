<div class="panel" style="margin-bottom: 24px">
    <h3>Chọn phim, rạp và ngày chiếu</h3>
    <form method="get" class="filters">
        <input type="hidden" name="page" value="admin/schedules" /><label
            >Phim<select name="movie">
                <?php foreach ( $movies as $item ): ?>
                <option value="<?= (int) $item['id'] ?>" <?= selected($movieId, $item['id']) ?>><?= e($item['title']) ?></option>
                <?php endforeach; ?>
            </select></label
        ><label
            >Rạp<select name="cinema">
                <?php foreach ( $cinemas as $cinema ): ?>
                <option value="<?= (int) $cinema['id'] ?>" <?= selected($cinemaId, $cinema['id']) ?>><?= e($cinema['name']) ?></option>
                <?php endforeach; ?>
            </select></label
        ><label
            >Ngày chiếu<select name="date">
                <?php foreach ( dates() as $day ): ?>
                <option value="<?= $day ?>" <?= selected($date, $day) ?>><?= date_label($day) ?></option>
                <?php endforeach; ?>
            </select></label
        ><button class="primary">Xem lịch</button>
    </form>
</div>
<section class="panel">
    <h3><?= e($movie['title']) ?> · <?= room_label($movieId) ?></h3>
    <p class="muted"><?= e($cinemas[$cinemaId]['name'] ?? '') ?> · <?= date_label($date) ?></p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Giờ chiếu</th>
                    <th>Ghế còn</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $slots as $time ): ?>
                <tr>
                    <td><b><?= e($time) ?></b></td>
                    <td><?= 80 - count($occupied["$movieId|$cinemaId|$date|$time"] ?? []) ?>/80</td>
                    <td><span class="status"><?= strtotime("$date $time") > time() ? 'Đang mở bán' : 'Đã bắt đầu' ?></span></td>
                    <td>
                        <form method="post" action="index.php">
                            <?= action('admin.schedule') ?><input
                                type="hidden"
                                name="_return"
                                value="admin/schedules"
                            /><?php foreach (
    [
        'movie' => $movieId,
        'cinema' => $cinemaId,
        'date' => $date,
        'time' => $time,
        'operation' => 'remove',
    ]
    as $key => $value
): ?><input
                                type="hidden"
                                name="<?= $key ?>"
                                value="<?= e($value) ?>"
                            /><?php endforeach; ?><button class="danger">Gỡ suất</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <form method="post" class="inline" action="index.php" style="margin-top: 25px">
        <?= action('admin.schedule') ?><input
            type="hidden"
            name="_return"
            value="admin/schedules"
        /><?php foreach ( ['movie' => $movieId, 'cinema' => $cinemaId, 'date' => $date] as $key => $value ): ?><input
            type="hidden"
            name="<?= $key ?>"
            value="<?= e($value) ?>"
        /><?php endforeach; ?><label
            >Giờ bắt đầu<input type="time" name="time" required /></label
        ><button class="primary">＋ Thêm suất chiếu</button>
    </form>
</section>
