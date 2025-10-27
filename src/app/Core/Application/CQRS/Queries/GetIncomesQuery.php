<?php

declare(strict_types=1);

namespace App\Core\Application\CQRS\Queries;

use App\Core\Application\DTO\IncomeFilterDTO;

class GetIncomesQuery
{
    public function __construct(
        public readonly IncomeFilterDTO $filter
    ) {}
}
