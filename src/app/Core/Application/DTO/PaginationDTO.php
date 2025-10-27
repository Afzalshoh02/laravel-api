<?php

declare(strict_types=1);

namespace App\Core\Application\DTO;

class PaginationDTO
{
    public function __construct(
        public readonly int $currentPage,
        public readonly int $perPage,
        public readonly int $total,
        public readonly int $lastPage,
        public readonly ?string $firstPageUrl,
        public readonly ?string $lastPageUrl,
        public readonly ?string $nextPageUrl,
        public readonly ?string $prevPageUrl
    ) {}

    public function toArray(): array
    {
        return [
            'current_page' => $this->currentPage,
            'per_page' => $this->perPage,
            'total' => $this->total,
            'last_page' => $this->lastPage,
            'first_page_url' => $this->firstPageUrl,
            'last_page_url' => $this->lastPageUrl,
            'next_page_url' => $this->nextPageUrl,
            'prev_page_url' => $this->prevPageUrl,
        ];
    }
}
