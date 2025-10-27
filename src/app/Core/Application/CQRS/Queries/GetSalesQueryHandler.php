<?php

declare(strict_types=1);

namespace App\Core\Application\CQRS\Queries;

use App\Core\Application\Services\SaleService;
use App\Core\Application\DTO\PaginatedResponseDTO;

class GetSalesQueryHandler
{
    public function __construct(
        private SaleService $saleService
    ) {}

    public function handle(GetSalesQuery $query): PaginatedResponseDTO
    {
        return $this->saleService->getSalesByFilter($query->filter);
    }
}
