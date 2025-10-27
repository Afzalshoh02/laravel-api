<?php

declare(strict_types=1);

namespace App\Core\Application\CQRS\Queries;

use App\Core\Application\Services\IncomeService;
use App\Core\Application\DTO\PaginatedResponseDTO;

class GetIncomesQueryHandler
{
    public function __construct(
        private IncomeService $incomeService
    ) {}

    public function handle(GetIncomesQuery $query): PaginatedResponseDTO
    {
        return $this->incomeService->getIncomesByFilter($query->filter);
    }
}
