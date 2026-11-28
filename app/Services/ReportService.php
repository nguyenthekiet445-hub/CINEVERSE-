<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

final class ReportService extends BaseService
{
    public function filter(array $rows, array $filters): array
    {
        $from = (string) ($filters['from'] ?? '');
        $to = (string) ($filters['to'] ?? '');
        if ($from && $to && $from > $to) {
            throw new RuntimeException('Ngày bắt đầu phải trước ngày kết thúc.', 422);
        }
        $keyword = normalize_text((string) ($filters['keyword'] ?? ''));
        $status = (string) ($filters['status'] ?? '');
        return array_values(
            array_filter(
                $rows,
                fn($row) => (!$from || substr($row['created'], 0, 10) >= $from) &&
                    (!$to || substr($row['created'], 0, 10) <= $to) &&
                    (!$status || $row['status'] === $status) &&
                    (!$keyword ||
                        str_contains(
                            normalize_text(
                                $row['id'] . ' ' . $row['name'] . ' ' . $row['movieTitle'],
                            ),
                            $keyword,
                        )),
            ),
        );
    }

    public function statistics(array $rows): array
    {
        $paid = array_filter($rows, fn($row) => $row['status'] !== 'Đã hủy');
        $revenue = 0;
        $tickets = 0;
        $customers = [];
        foreach ($paid as $row) {
            $revenue += $row['total'];
            $tickets += count($row['seats']);
            $customers[$row['userId']] = true;
        }
        return [
            'revenue' => $revenue,
            'tickets' => $tickets,
            'orders' => count($rows),
            'customers' => count($customers),
            'cancelled' => count($rows) - count($paid),
        ];
    }
}
