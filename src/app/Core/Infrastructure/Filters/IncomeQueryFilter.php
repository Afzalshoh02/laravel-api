<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Filters;

use Illuminate\Database\Eloquent\Builder;
use App\Core\Application\DTO\IncomeFilterDTO;

class IncomeQueryFilter
{
    public function apply(Builder $query, IncomeFilterDTO $filter): void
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

        $query->orderBy('date', 'desc')
            ->orderBy('income_id', 'desc');
    }
}
