<?php

declare(strict_types=1);

namespace App\Core\Domain\Interfaces\Repositories;

use App\Core\Domain\Entities\Order;
use App\Core\Domain\ValueObjects\OrderId;
use App\Core\Application\DTO\OrderFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;

interface OrderRepositoryInterface
{
    public function findById(OrderId $id): ?Order;

    public function findByFilter(OrderFilterDTO $filter): PaginatedResponseDTO;

    public function save(Order $order): void;

    public function delete(Order $order): void;

    public function getTotalOrdersByDateRange(OrderFilterDTO $filter): int;
}
