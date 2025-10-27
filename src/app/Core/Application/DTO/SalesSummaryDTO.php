<?php

declare(strict_types=1);

namespace App\Core\Application\DTO;

class SalesSummaryDTO
{
    public function __construct(
        public readonly float $totalSales,
        public readonly int $totalOrders,
        public readonly float $averageOrderValue
    ) {}

    public function toArray(): array
    {
        return [
            'total_sales' => $this->totalSales,
            'total_orders' => $this->totalOrders,
            'average_order_value' => $this->averageOrderValue,
        ];
    }
}
