<?php

declare(strict_types=1);

namespace App\Core\Application\DTO;

class PaginatedResponseDTO
{
    public function __construct(
        public readonly array $data,
        public readonly PaginationDTO $pagination
    ) {}

    public function toArray(): array
    {
        return [
            'data' => $this->data,
            'meta' => $this->pagination->toArray(),
        ];
    }
}
