<?php

declare(strict_types=1);

namespace App\Core\Application\CQRS\Queries;

use App\Core\Application\DTO\SaleFilterDTO;

class GetSalesQuery
{
    public function __construct(
        public readonly SaleFilterDTO $filter
    ) {}
}
