<?php

declare(strict_types=1);

namespace App\Core\Application\Services;

use App\Core\Domain\Interfaces\Repositories\SaleRepositoryInterface;
use App\Core\Domain\Interfaces\Services\CacheServiceInterface;
use App\Core\Application\DTO\SaleFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;
use App\Core\Application\DTO\SalesSummaryDTO;

class SaleService
{
    private const CACHE_TTL = 300;

    public function __construct(
        private SaleRepositoryInterface $saleRepository,
        private CacheServiceInterface $cacheService
    ) {}

    public function getSalesByFilter(SaleFilterDTO $filter): PaginatedResponseDTO
    {
        $cacheKey = $this->generateCacheKey('sales_filter', $filter);

        return $this->cacheService->remember(
            $cacheKey,
            self::CACHE_TTL,
            fn() => $this->saleRepository->findByFilter($filter)
        );
    }

    public function getSalesSummary(SaleFilterDTO $filter): SalesSummaryDTO
    {
        $cacheKey = $this->generateCacheKey('sales_summary', $filter);

        return $this->cacheService->remember(
            $cacheKey,
            self::CACHE_TTL,
            fn() => $this->calculateSummary($filter)
        );
    }

    private function calculateSummary(SaleFilterDTO $filter): SalesSummaryDTO
    {
        $sales = $this->saleRepository->findByFilter($filter);
        $totalSales = $this->saleRepository->getTotalSalesByDateRange($filter);

        return new SalesSummaryDTO(
            totalSales: $totalSales,
            totalOrders: $sales->pagination->total,
            averageOrderValue: $sales->pagination->total > 0 ? $totalSales / $sales->pagination->total : 0
        );
    }

    private function generateCacheKey(string $type, SaleFilterDTO $filter): string
    {
        $params = [
            $type,
            $filter->dateFrom->format('Y-m-d'),
            $filter->dateTo->format('Y-m-d'),
            $filter->limit,
            $filter->page
        ];

        return 'api_' . md5(implode('_', $params));
    }
}
