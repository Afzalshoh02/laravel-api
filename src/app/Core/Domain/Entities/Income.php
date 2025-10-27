<?php

declare(strict_types=1);

namespace App\Core\Domain\Entities;

use App\Core\Domain\ValueObjects\IncomeId;
use App\Core\Domain\ValueObjects\Price;
use DateTimeImmutable;

class Income
{
    private function __construct(
        private IncomeId $id,
        private int $incomeId,
        private string $number,
        private DateTimeImmutable $date,
        private DateTimeImmutable $lastChangeDate,
        private string $supplierArticle,
        private string $techSize,
        private int $barcode,
        private int $quantity,
        private Price $totalPrice,
        private DateTimeImmutable $dateClose,
        private string $warehouseName,
        private int $nmId,
        private DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt
    ) {}

    public static function create(array $attributes): self
    {
        return new self(
            IncomeId::generate(),
            (int) $attributes['income_id'],
            $attributes['number'] ?? '',
            new DateTimeImmutable($attributes['date']),
            new DateTimeImmutable($attributes['last_change_date']),
            $attributes['supplier_article'],
            $attributes['tech_size'],
            (int) $attributes['barcode'],
            (int) $attributes['quantity'],
            Price::fromString($attributes['total_price']),
            new DateTimeImmutable($attributes['date_close']),
            $attributes['warehouse_name'],
            (int) $attributes['nm_id'],
            new DateTimeImmutable(),
            new DateTimeImmutable()
        );
    }

    public function getId(): IncomeId { return $this->id; }
    public function getIncomeId(): int { return $this->incomeId; }
    public function getNumber(): string { return $this->number; }
    public function getDate(): DateTimeImmutable { return $this->date; }
    public function getLastChangeDate(): DateTimeImmutable { return $this->lastChangeDate; }
    public function getSupplierArticle(): string { return $this->supplierArticle; }
    public function getTechSize(): string { return $this->techSize; }
    public function getBarcode(): int { return $this->barcode; }
    public function getQuantity(): int { return $this->quantity; }
    public function getTotalPrice(): Price { return $this->totalPrice; }
    public function getDateClose(): DateTimeImmutable { return $this->dateClose; }
    public function getWarehouseName(): string { return $this->warehouseName; }
    public function getNmId(): int { return $this->nmId; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): DateTimeImmutable { return $this->updatedAt; }

    public function isInDateRange(DateTimeImmutable $start, DateTimeImmutable $end): bool
    {
        return $this->date >= $start && $this->date <= $end;
    }

    public function getTotalValue(): Price
    {
        return $this->totalPrice->multiply($this->quantity);
    }
}
