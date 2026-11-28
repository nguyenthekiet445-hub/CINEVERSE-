<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Services\TransactionService;
use RuntimeException;

final class BookingController extends Controller
{
    public function submit(string $action, array $input): never
    {
        $user = $this->store->member();
        if ($action === 'cancel') {
            $booking = $this->findBooking((string) ($input['id'] ?? ''));
            $booking['status'] = 'Đã hủy';
            (new TransactionService($this->store))->save(['bookings' => [$booking]]);
            flash('Đã hủy vé và giải phóng ghế.');
            redirect('history');
        }
        $draft = $_SESSION['booking_draft'] ?? null;
        if (
            !$draft ||
            $draft['expires'] < time() ||
            $draft['ownerId'] !== (int) $user['id'] ||
            !hash_equals($draft['nonce'], (string) ($input['nonce'] ?? ''))
        ) {
            throw new RuntimeException(
                'Phiên đặt vé đã hết hạn. Vui lòng chọn lại suất chiếu.',
                422,
            );
        }
        if ($action === 'seats') {
            $seats = $input['seats'] ?? [];
            if (($input['operation'] ?? '') === 'auto') {
                $seats = $this->autoSeats($draft, (int) ($input['count'] ?? 2));
            }
            if (
                !is_array($seats) ||
                count($seats) < 1 ||
                count($seats) > 8 ||
                count(array_unique($seats)) !== count($seats)
            ) {
                throw new RuntimeException('Vui lòng chọn từ 1 đến 8 ghế khác nhau.', 422);
            }
            $occupied = (array) $this->store->snapshot()['occupied'];
            $taken = $occupied[slot_key($draft)] ?? [];
            foreach ($seats as $seat) {
                if (
                    !is_string($seat) ||
                    !preg_match('/^[A-H](10|[1-9])$/D', $seat) ||
                    in_array($seat, $taken, true)
                ) {
                    throw new RuntimeException('Ghế không hợp lệ hoặc vừa có người đặt.', 422);
                }
            }
            $draft['seats'] = $seats;
            $draft['step'] = ($input['operation'] ?? '') === 'auto' ? 1 : 2;
        } elseif ($action === 'combos') {
            if ($draft['step'] < 2 || !$draft['seats']) {
                throw new RuntimeException('Vui lòng chọn ghế trước.', 422);
            }
            $quantities = $input['combos'] ?? [];
            if (!is_array($quantities) || count($quantities) !== 3) {
                throw new RuntimeException('Combo không hợp lệ.', 422);
            }
            foreach ($quantities as $quantity) {
                if (
                    filter_var($quantity, FILTER_VALIDATE_INT) === false ||
                    (int) $quantity < 0 ||
                    (int) $quantity > 10
                ) {
                    throw new RuntimeException('Số lượng combo phải từ 0 đến 10.', 422);
                }
            }
            $draft['combos'] = array_values(array_map('intval', $quantities));
            $draft['step'] = 3;
        } elseif ($action === 'back') {
            $draft['step'] = max(1, $draft['step'] - 1);
        } elseif ($action === 'checkout') {
            if ($draft['step'] !== 3 || !$draft['seats']) {
                throw new RuntimeException('Vui lòng hoàn tất bước chọn ghế và combo.', 422);
            }
            $code = strtoupper(trim((string) ($input['code'] ?? '')));
            if (!in_array($code, ['', 'CINE10'], true)) {
                throw new RuntimeException('Mã ưu đãi không hợp lệ.', 422);
            }
            $draft['code'] = $code;
            if (($input['operation'] ?? '') !== 'promo') {
                if (empty($input['agree'])) {
                    throw new RuntimeException(
                        'Vui lòng xác nhận thông tin và quy định đặt vé.',
                        422,
                    );
                }
                (new TransactionService($this->store))->save(['bookings' => [$draft]]);
                unset($_SESSION['booking_draft']);
                flash('Đặt vé thành công.');
                redirect('success', ['id' => $draft['id']]);
            }
        } else {
            throw new RuntimeException('Thao tác không hợp lệ.', 404);
        }
        $_SESSION['booking_draft'] = $draft;
        $this->backToDraft($draft);
    }

    private function autoSeats(array $draft, int $count): array
    {
        if ($count < 1 || $count > 8) {
            throw new RuntimeException('Số ghế phải từ 1 đến 8.', 422);
        }
        $occupied = (array) $this->store->snapshot()['occupied'];
        $taken = $occupied[slot_key($draft)] ?? [];
        foreach (str_split('EDFCGBHA') as $row) {
            foreach ([4, 6, 3, 7, 2, 8, 1, 9, 10, 5] as $start) {
                if ($start + $count - 1 > 10 || ($start <= 5 && $start + $count - 1 > 5)) {
                    continue;
                }
                $seats = array_map(fn($n) => $row . $n, range($start, $start + $count - 1));
                if (!array_intersect($seats, $taken)) {
                    return $seats;
                }
            }
        }
        throw new RuntimeException('Không đủ ghế liền nhau. Hãy giảm số lượng.', 422);
    }

    private function backToDraft(array $draft): never
    {
        redirect('booking', [
            'id' => $draft['movieId'],
            'cinema' => $draft['cinema'],
            'date' => $draft['date'],
            'time' => $draft['time'],
        ]);
    }

    private function findBooking(string $id): array
    {
        foreach ($this->store->snapshot()['bookings'] as $booking) {
            if ($booking['id'] === $id) {
                return $booking;
            }
        }
        throw new RuntimeException('Không tìm thấy vé.', 404);
    }
}
