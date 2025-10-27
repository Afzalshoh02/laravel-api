<?php

declare(strict_types=1);

namespace App\Core\Application\CQRS\Queries;

use App\Core\Application\Services\OrderService;
use App\Core\Application\DTO\PaginatedResponseDTO;

class GetOrdersQueryHandler
{
    public function __construct(
        private OrderService $orderService
    ) {}

    public function handle(GetOrdersQuery $query): PaginatedResponseDTO
    {
        return $this->orderService->getOrdersByFilter($query->filter);
    }
}
