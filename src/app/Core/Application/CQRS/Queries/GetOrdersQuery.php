<?php

declare(strict_types=1);

namespace App\Core\Application\CQRS\Queries;

use App\Core\Application\DTO\OrderFilterDTO;

class GetOrdersQuery
{
    public function __construct(
        public readonly OrderFilterDTO $filter
    ) {}
}
