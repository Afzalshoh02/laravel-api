<?php

declare(strict_types=1);

namespace App\Core\Application\Services;

use App\Core\Domain\Interfaces\Repositories\OrderRepositoryInterface;
use App\Core\Domain\Interfaces\Services\CacheServiceInterface;
use App\Core\Application\DTO\OrderFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;

class OrderService
{
    private const CACHE_TTL = 300;

    public function __construct(
        private OrderRepositoryInterface $orderRepository,
        private CacheServiceInterface $cacheService
    ) {}

    public function getOrdersByFilter(OrderFilterDTO $filter): PaginatedResponseDTO
    {
        $cacheKey = $this->generateCacheKey('orders_filter', $filter);

        return $this->cacheService->remember(
            $cacheKey,
            self::CACHE_TTL,
            fn() => $this->orderRepository->findByFilter($filter)
        );
    }

    private function generateCacheKey(string $type, OrderFilterDTO $filter): string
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
