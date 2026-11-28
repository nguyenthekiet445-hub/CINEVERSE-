<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vé điện tử Cineverse · <?= e($ticket['id']) ?></title>
    <style>
        body { margin: 0; padding: 32px 16px; background: #f7f5fb; color: #312940; font: 16px/1.6 Arial, sans-serif; }
        main { max-width: 720px; margin: auto; padding: 32px; border: 1px solid #e6deee; border-radius: 24px; background: #fff; }
        img { float: right; width: 120px; margin: 0 0 20px 24px; border-radius: 16px; }
        h1 { font-size: 28px; line-height: 1.3; }
        h2 { font-size: 16px; color: #87709e; }
        hr { border: 0; border-top: 1px dashed #cfc0df; margin: 24px 0; clear: both; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px 0; text-align: left; }
        th { font-weight: normal; color: #776b85; width: 42%; }
        .total { font-size: 24px; color: #8d73ad; }
        .note { margin-top: 24px; font-size: 13px; color: #776b85; }
        @media print { body { background: white; padding: 0; } main { border: 0; } }
    </style>
</head>
<body>
<main>
    <img src="<?= e($posterData) ?>" alt="Poster <?= e($movie['title']) ?>">
    <h2>CINEVERSE · VÉ ĐIỆN TỬ</h2>
    <h1><?= e($ticket['movieTitle']) ?></h1>
    <p>Mã vé: <strong><?= e($ticket['id']) ?></strong><br>Trạng thái: <?= e($ticket['status']) ?></p>
    <hr>
    <table>
        <tr><th>Rạp</th><td><?= e($cinemas[$ticket['cinema']]['name'] ?? '') ?></td></tr>
        <tr><th>Phòng</th><td><?= room_label($ticket['movieId']) ?></td></tr>
        <tr><th>Suất chiếu</th><td><?= date_label($ticket['date']) ?> · <?= e($ticket['time']) ?></td></tr>
        <tr><th>Ghế</th><td><?= e(implode(', ', $ticket['seats'])) ?></td></tr>
        <tr><th>Người đặt</th><td><?= e($ticket['name']) ?></td></tr>
        <tr><th>Email</th><td><?= e($ticket['email']) ?></td></tr>
        <tr><th>Tiền vé</th><td><?= money($ticket['tickets']) ?></td></tr>
        <tr><th>Combo</th><td><?= money($ticket['food']) ?></td></tr>
        <tr><th>Giảm giá</th><td><?= money($ticket['discount']) ?></td></tr>
        <tr><th>Tổng</th><td class="total"><?= money($ticket['total']) ?></td></tr>
    </table>
    <p class="note">Vé minh họa cho đồ án, không sử dụng tại rạp thật. Có thể in hoặc lưu PDF bằng chức năng in của trình duyệt. Nội dung là bản chụp trạng thái tại thời điểm tải; tra cứu lại trong tài khoản để xem trạng thái mới nhất.</p>
</main>
</body>
</html>
