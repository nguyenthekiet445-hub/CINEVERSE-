<div class="section-head">
    <span class="muted">Quản lý phim đang chiếu và sắp chiếu</span
    ><a class="button primary" href="<?= e(url('admin/movies', ['new' => 1])) ?>">＋ Thêm phim</a>
</div>
<form class="toolbar" method="get">
    <input type="hidden" name="page" value="admin/movies" /><input
        name="keyword"
        placeholder="Tìm tên phim…"
        value="<?= e($_GET['keyword'] ?? '') ?>"
    /><select name="status">
        <option value="">Tất cả trạng thái</option>
        <option value="now" <?= selected($_GET['status'] ?? '', 'now') ?>>Đang chiếu</option>
        <option value="soon" <?= selected($_GET['status'] ?? '', 'soon') ?>>Sắp chiếu</option></select
    ><button>Lọc</button>
</form>
<?php if ( isset($_GET['new']) || $editing ): ?>
<section class="panel" style="margin-bottom: 24px">
    <h2><?= $editing ? 'Cập nhật phim' : 'Thêm phim' ?></h2>
    <form method="post" action="index.php">
        <?= action('admin.movie') ?><input type="hidden" name="id" value="<?= e($form['id']) ?>" /><input
            type="hidden"
            name="_return"
            value="admin/movies"
        /><label
            >Tên phim<input name="title" value="<?= old('title', $form['title']) ?>" required maxlength="100"
        /></label>
        <div class="form-grid">
            <?php foreach ( ['genre' => 'Thể loại', 'director' => 'Đạo diễn'] as $key => $label ): ?><label
                ><?= $label ?><input
                    name="<?= $key ?>"
                    value="<?= old($key, $form[$key]) ?>"
                    required
                    maxlength="70" /></label
            ><?php endforeach; ?><label
                >Thời lượng (phút)<input
                    name="duration"
                    type="number"
                    min="30"
                    max="300"
                    value="<?= old('duration', $form['duration']) ?>"
                    required /></label
            ><label
                >Điểm đánh giá<input
                    name="rating"
                    type="number"
                    min="0"
                    max="10"
                    step="0.1"
                    value="<?= old('rating', $form['rating']) ?>"
                    required /></label
            ><label
                >Độ tuổi<select name="age">
                    <?php foreach ( ['P', 'T13', 'T16', 'T18'] as $age ): ?>
                    <option <?= selected($form['age'], $age) ?>><?= $age ?></option>
                    <?php endforeach; ?>
                </select></label
            ><label
                >Trạng thái<select name="status">
                    <option value="now" <?= selected($form['status'], 'now') ?>>Đang chiếu</option>
                    <option value="soon" <?= selected($form['status'], 'soon') ?>>Sắp chiếu</option>
                </select></label
            >
        </div>
        <label
            >Poster<select name="poster">
                <?php for ( $index = 0; $index < 8; $index++ ): ?>
                <option value="<?= $index ?>" <?= selected($form['poster'], $index) ?>>Mẫu <?= $index + 1 ?></option>
                <?php endfor; ?>
            </select></label
        ><label
            >Nội dung<textarea name="description" rows="4" maxlength="2000" required>
<?= old('description', $form['description']) ?></textarea></label
        ><button class="primary">Lưu phim</button>
        <a class="button ghost" href="<?= e(url('admin/movies')) ?>">Đóng</a>
    </form>
</section>
<?php endif; ?>
<div class="panel table-wrap">
    <table>
        <thead>
            <tr>
                <th>Phim</th>
                <th>Thể loại</th>
                <th>Thời lượng</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $movie): ?>
            <tr>
                <td><img src="<?= e(poster($movie)) ?>" alt="" /><?= e($movie['title']) ?></td>
                <td><?= e($movie['genre']) ?></td>
                <td><?= (int) $movie[ 'duration' ] ?> phút</td>
                <td><span class="status"><?= $movie['status'] === 'now' ? 'Đang chiếu' : 'Sắp chiếu' ?></span></td>
                <td>
                    <a class="button" href="<?= e(url('admin/movies', ['edit' => $movie['id']])) ?>">Sửa</a>
                    <form method="post" action="index.php" class="php-inline-form">
                        <?= action('admin.deleteMovie') ?><input
                            type="hidden"
                            name="id"
                            value="<?= (int) $movie[ 'id' ] ?>"
                        /><input type="hidden" name="_return" value="admin/movies" />
                        <details class="php-confirm">
                            <summary class="danger">Xóa</summary>
                            <p>Xác nhận xóa phim?</p>
                            <button class="danger">Xác nhận xóa</button>
                        </details>
                    </form>
                </td>
            </tr>
            <?php endforeach; if (!$rows): ?>
            <tr>
                <td colspan="5">Không có phim phù hợp.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
