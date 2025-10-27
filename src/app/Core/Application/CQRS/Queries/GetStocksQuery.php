<?php

declare(strict_types=1);

namespace App\Core\Application\CQRS\Queries;

use App\Core\Application\DTO\StockFilterDTO;

class GetStocksQuery
{
    public function __construct(
        public readonly StockFilterDTO $filter
    ) {}
}
