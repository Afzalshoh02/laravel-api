<?php

declare(strict_types=1);

namespace App\Core\Domain\Interfaces\Repositories;

use App\Core\Domain\Entities\Stock;
use App\Core\Domain\ValueObjects\StockId;
use App\Core\Application\DTO\StockFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;

interface StockRepositoryInterface
{
    public function findById(StockId $id): ?Stock;

    public function findByFilter(StockFilterDTO $filter): PaginatedResponseDTO;

    public function save(Stock $stock): void;

    public function delete(Stock $stock): void;

    public function getTotalQuantityByWarehouse(string $warehouseName): int;
}
