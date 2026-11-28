<?php

declare(strict_types=1);

namespace App\Services;

final class BookingService extends BaseService
{
    public function save(array $input, array $user): void
    {
        $id = (string) ($input['id'] ?? '');
        if (!preg_match('/^CV[A-Z0-9]{6,35}$/D', $id)) {
            $this->fail('Mã vé không hợp lệ.');
        }
        $existing = $this->store->bookings->findForUpdate($id);
        if ($existing) {
            $this->updateStatus($existing, $input, $user);
            return;
        }
        $this->create($id, $input, $user);
    }

    private function updateStatus(array $existing, array $input, array $user): void
    {
        $booking = json_decode($existing['data'], true, 512, JSON_THROW_ON_ERROR);
        if ($user['role'] !== 'admin' && (int) $existing['user_id'] !== (int) $user['id']) {
            $this->fail('Không có quyền sửa vé.', 403);
        }
        $status = $input['status'] ?? '';
        if ($status === $existing['status']) {
            return;
        }
        if (
            $existing['status'] === 'Đã hủy' ||
            !in_array($status, ['Đã sử dụng', 'Đã hủy'], true)
        ) {
            $this->fail('Trạng thái vé không hợp lệ.');
        }
        $started = strtotime($booking['date'] . ' ' . $booking['time']) <= time();
        if (
            $user['role'] !== 'admin' &&
            ($status !== 'Đã hủy' || $existing['status'] !== 'Đã thanh toán' || $started)
        ) {
            $this->fail('Không thể hủy vé này.');
        }
        if ($status === 'Đã sử dụng' && !$started) {
            $this->fail('Chỉ đánh dấu sử dụng từ giờ chiếu.');
        }
        $booking['status'] = $status;
        $this->store->bookings->updateStatus($booking['id'], $status, $booking);
    }

    private function create(string $id, array $input, array $user): void
    {
        $movieId = (int) ($input['movieId'] ?? 0);
        $this->store->movies->lock($movieId);
        $movie = $this->store->movies->find($movieId);
        $cinema = (int) ($input['cinema'] ?? -1);
        $date = (string) ($input['date'] ?? '');
        $time = (string) ($input['time'] ?? '');
        $this->checkDate($date);
        if (
            $movie['status'] !== 'now' ||
            !in_array($cinema, $movie['cinemas'], true) ||
            !in_array($time, $this->store->slots($movie, $cinema, $date), true) ||
            strtotime("$date $time") <= time()
        ) {
            $this->fail('Suất chiếu không còn hợp lệ.');
        }
        $seats = $input['seats'] ?? [];
        if (
            !is_array($seats) ||
            count($seats) < 1 ||
            count($seats) > 8 ||
            count(array_unique($seats)) !== count($seats)
        ) {
            $this->fail('Vui lòng chọn từ 1 đến 8 ghế khác nhau.');
        }
        foreach ($seats as $seat) {
            if (!is_string($seat) || !preg_match('/^[A-H](10|[1-9])$/D', $seat)) {
                $this->fail('Ghế không hợp lệ.');
            }
        }
        $combos = $input['combos'] ?? [];
        if (!is_array($combos) || count($combos) !== 3 || !array_is_list($combos)) {
            $this->fail('Combo không hợp lệ.');
        }
        foreach ($combos as $quantity) {
            if (!is_int($quantity) || $quantity < 0 || $quantity > 10) {
                $this->fail('Số lượng combo không hợp lệ.');
            }
        }
        $code = (string) ($input['code'] ?? '');
        if (!in_array($code, ['', 'CINE10'], true)) {
            $this->fail('Mã ưu đãi không hợp lệ.');
        }
        $booking = [
            'id' => $id,
            'movieId' => $movieId,
            'movieTitle' => $movie['title'],
            'cinema' => $cinema,
            'date' => $date,
            'time' => $time,
            'seats' => $seats,
            'combos' => $combos,
            'code' => $code,
            'userId' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'phone' => $user['phone'],
            'payment' => 'Thanh toán mô phỏng',
            'status' => 'Đã thanh toán',
            'created' => date('c'),
        ];
        $totals = (new PricingService($this->store))->calculate($booking);
        // The unique seat key is the final protection against simultaneous checkouts.
        $this->store->bookings->create($booking + $totals);
    }
}
