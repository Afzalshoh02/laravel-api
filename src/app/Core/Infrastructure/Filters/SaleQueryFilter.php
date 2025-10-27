<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Filters;

use Illuminate\Database\Eloquent\Builder;
use App\Core\Application\DTO\SaleFilterDTO;

class SaleQueryFilter
{
    public function apply(Builder $query, SaleFilterDTO $filter): void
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

        if ($filter->brand) {
            $query->where('brand', $filter->brand);
        }

        $query->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc');
    }
}
