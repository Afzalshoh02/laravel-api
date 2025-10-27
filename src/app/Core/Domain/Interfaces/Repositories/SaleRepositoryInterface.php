<?php

declare(strict_types=1);

namespace App\Core\Domain\Interfaces\Repositories;

use App\Core\Domain\Entities\Sale;
use App\Core\Domain\ValueObjects\SaleId;
use App\Core\Application\DTO\SaleFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;

interface SaleRepositoryInterface
{
    public function findById(SaleId $id): ?Sale;

    public function findByFilter(SaleFilterDTO $filter): PaginatedResponseDTO;

    public function save(Sale $sale): void;

    public function delete(Sale $sale): void;

    public function getTotalSalesByDateRange(SaleFilterDTO $filter): float;
}
