<?php

declare(strict_types=1);

namespace App\Core\Application\Services;

use App\Core\Domain\Interfaces\Repositories\StockRepositoryInterface;
use App\Core\Domain\Interfaces\Services\CacheServiceInterface;
use App\Core\Application\DTO\StockFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;

class StockService
{
    private const CACHE_TTL = 300;

    public function __construct(
        private StockRepositoryInterface $stockRepository,
        private CacheServiceInterface $cacheService
    ) {}

    public function getStocksByFilter(StockFilterDTO $filter): PaginatedResponseDTO
    {
        $cacheKey = $this->generateCacheKey('stocks_filter', $filter);

        return $this->cacheService->remember(
            $cacheKey,
            self::CACHE_TTL,
            fn() => $this->stockRepository->findByFilter($filter)
        );
    }

    private function generateCacheKey(string $type, StockFilterDTO $filter): string
    {
        $params = [
            $type,
            $filter->dateFrom->format('Y-m-d'),
            $filter->limit,
            $filter->page
        ];

        return 'api_' . md5(implode('_', $params));
    }
}
