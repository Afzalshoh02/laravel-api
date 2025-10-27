<?php

declare(strict_types=1);

namespace App\Core\Application\Services;

use App\Core\Domain\Interfaces\Repositories\IncomeRepositoryInterface;
use App\Core\Domain\Interfaces\Services\CacheServiceInterface;
use App\Core\Application\DTO\IncomeFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;

class IncomeService
{
    private const CACHE_TTL = 300;

    public function __construct(
        private IncomeRepositoryInterface $incomeRepository,
        private CacheServiceInterface $cacheService
    ) {}

    public function getIncomesByFilter(IncomeFilterDTO $filter): PaginatedResponseDTO
    {
        $cacheKey = $this->generateCacheKey('incomes_filter', $filter);

        return $this->cacheService->remember(
            $cacheKey,
            self::CACHE_TTL,
            fn() => $this->incomeRepository->findByFilter($filter)
        );
    }

    private function generateCacheKey(string $type, IncomeFilterDTO $filter): string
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
