<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Filters;

use Illuminate\Database\Eloquent\Builder;
use App\Core\Application\DTO\OrderFilterDTO;

class OrderQueryFilter
{
    public function apply(Builder $query, OrderFilterDTO $filter): void
    {
        $query->whereBetween('date', [
            $filter->dateFrom->format('Y-m-d'),
            $filter->dateTo->format('Y-m-d')
        ]);

        if ($filter->warehouseName) {
            $query->where('warehouse_name', $filter->warehouseName);
        }

        if ($filter->nmId) {
            $query->where('nm_id', $filter->nmId);
        }

        if ($filter->isCancel !== null) {
            $query->where('is_cancel', $filter->isCancel);
        }

        $query->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc');
    }
}
