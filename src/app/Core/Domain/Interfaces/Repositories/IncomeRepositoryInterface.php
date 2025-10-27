<?php

declare(strict_types=1);

namespace App\Core\Domain\Interfaces\Repositories;

use App\Core\Domain\Entities\Income;
use App\Core\Domain\ValueObjects\IncomeId;
use App\Core\Application\DTO\IncomeFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;

interface IncomeRepositoryInterface
{
    public function findById(IncomeId $id): ?Income;

    public function findByFilter(IncomeFilterDTO $filter): PaginatedResponseDTO;

    public function save(Income $income): void;

    public function delete(Income $income): void;

    public function getTotalIncomeByDateRange(IncomeFilterDTO $filter): float;
}
