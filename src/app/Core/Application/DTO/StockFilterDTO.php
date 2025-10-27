<?php

declare(strict_types=1);

namespace App\Core\Application\DTO;

use DateTimeImmutable;

class StockFilterDTO
{
    public function __construct(
        public readonly DateTimeImmutable $dateFrom,
        public readonly int $limit = 500,
        public readonly int $page = 1
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            new DateTimeImmutable($data['dateFrom']),
            isset($data['limit']) ? min((int) $data['limit'], 500) : 500,
            isset($data['page']) ? max((int) $data['page'], 1) : 1
        );
    }
}
