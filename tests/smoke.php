<?php

declare(strict_types=1);

use App\Models\Store;
use App\Services\PricingService;
use App\Validation\InputValidator;

require dirname(__DIR__) . '/app/Core/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Chỉ chạy bằng PHP CLI.');
}

$passed = 0;

function check(bool $condition, string $description): void
{
    global $passed;

    if (!$condition) {
        throw new RuntimeException($description);
    }

    $passed++;
    echo '[PASS] ' . $description . PHP_EOL;
}

try {
    check(in_array('mysql', PDO::getAvailableDrivers(), true), 'PDO MySQL khả dụng');

    $store = new Store();
    $movies = $store->movies->all();
    check(count($movies) > 0, 'Đọc được dữ liệu phim từ MySQL');
    check(count($store->catalog->cinemas()) === 3, 'Có đủ 3 rạp khởi tạo');
    check(count($store->catalog->combos()) === 3, 'Có đủ 3 combo khởi tạo');

    $totals = (new PricingService($store))->calculate([
        'seats' => ['E4', 'E5'],
        'combos' => [1, 0, 0],
        'code' => 'CINE10',
    ]);
    check($totals['total'] === 260100, 'Giá vé VIP, combo và CINE10 chính xác');
    check(normalize_text('Hành Tinh CÁT') === 'hanh tinh cat', 'Tìm kiếm tiếng Việt không dấu');

    $validator = new InputValidator();
    $hash = $validator->password('Test@1234');
    check(password_verify('Test@1234', $hash), 'Băm và kiểm tra mật khẩu');
    $validator->checkDate(date('Y-m-d', strtotime('+1 day')));
    check(true, 'Chấp nhận ngày trong khoảng mở bán');

    $indexes = $store->run('SHOW INDEX FROM booked_seats')->fetchAll();
    $primaryColumns = array_column(
        array_filter($indexes, fn(array $index): bool => $index['Key_name'] === 'PRIMARY'),
        'Column_name',
    );
    check($primaryColumns === ['slot_key', 'seat'], 'Khóa duy nhất chống bán trùng ghế');

    echo PHP_EOL . $passed . ' kiểm tra đã đạt. Không thay đổi dữ liệu nghiệp vụ.' . PHP_EOL;
} catch (Throwable $exception) {
    fwrite(STDERR, '[FAIL] ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
