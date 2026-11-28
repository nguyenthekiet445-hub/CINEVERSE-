<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use RuntimeException;

final class ReportController extends Controller
{
    public function export(): never
    {
        $this->store->admin();
        $page = $_GET['page'] ?? '';
        if (!in_array($page, ['admin/bookings', 'admin/reports'], true)) {
            throw new RuntimeException('Không có báo cáo này.', 404);
        }
        $rows = (new \App\Services\ReportService($this->store))->filter(
            $this->store->snapshot()['bookings'],
            $_GET,
        );
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="cineverse-' . date('Y-m-d') . '.csv"');
        $stream = fopen('php://output', 'w');
        fwrite($stream, "\xEF\xBB\xBF");
        $records = [
            ['Mã vé', 'Khách hàng', 'Phim', 'Ngày', 'Giờ', 'Ghế', 'Tổng tiền', 'Trạng thái'],
        ];
        foreach ($rows as $row) {
            $records[] = [
                $row['id'],
                $row['name'],
                $row['movieTitle'],
                $row['date'],
                $row['time'],
                implode(', ', $row['seats']),
                $row['total'],
                $row['status'],
            ];
        }
        foreach ($records as $record) {
            fputcsv(
                $stream,
                array_map(
                    fn($cell) => preg_match('/^[=+@\-\t\r]/', (string) $cell) ? "'" . $cell : $cell,
                    $record,
                ),
                ',',
                '"',
                '',
            );
        }
        fclose($stream);
        exit();
    }
}
