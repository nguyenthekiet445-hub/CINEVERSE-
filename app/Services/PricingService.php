<?php

declare(strict_types=1);

namespace App\Services;

final class PricingService extends BaseService
{
    public function calculate(array $draft): array
    {
        $tickets = 0;
        foreach ($draft['seats'] as $seat) {
            $tickets += preg_match('/^[DEF]/', $seat) ? 110000 : 85000;
        }
        $prices = $this->store->catalog->prices();
        $food = 0;
        foreach ($draft['combos'] as $index => $quantity) {
            $food += $prices[$index] * $quantity;
        }
        $discount =
            $draft['code'] === 'CINE10' ? min(50000, (int) round(($tickets + $food) * 0.1)) : 0;
        return [
            'tickets' => $tickets,
            'food' => $food,
            'discount' => $discount,
            'total' => $tickets + $food - $discount,
        ];
    }
}
