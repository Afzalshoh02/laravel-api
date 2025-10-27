<?php

declare(strict_types=1);

namespace App\Core\Application\CQRS\Queries;

use App\Core\Application\Services\StockService;
use App\Core\Application\DTO\PaginatedResponseDTO;

class GetStocksQueryHandler
{
    public function __construct(
        private StockService $stockService
    ) {}

    public function handle(GetStocksQuery $query): PaginatedResponseDTO
    {
        return $this->stockService->getStocksByFilter($query->filter);
    }
}
