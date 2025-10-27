<?php

declare(strict_types=1);

namespace App\Core\Domain\Entities;

use App\Core\Domain\ValueObjects\OrderId;
use App\Core\Domain\ValueObjects\Price;
use DateTimeImmutable;

class Order
{
    private function __construct(
        private OrderId $id,
        private string $gNumber,
        private DateTimeImmutable $date,
        private DateTimeImmutable $lastChangeDate,
        private string $supplierArticle,
        private string $techSize,
        private int $barcode,
        private Price $totalPrice,
        private int $discountPercent,
        private string $warehouseName,
        private string $oblast,
        private int $incomeId,
        private string $odid,
        private int $nmId,
        private string $subject,
        private string $category,
        private string $brand,
        private bool $isCancel,
        private ?DateTimeImmutable $cancelDt,
        private DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt
    ) {}

    public static function create(array $attributes): self
    {
        return new self(
            OrderId::generate(),
            $attributes['g_number'],
            new DateTimeImmutable($attributes['date']),
            new DateTimeImmutable($attributes['last_change_date']),
            $attributes['supplier_article'],
            $attributes['tech_size'],
            (int) $attributes['barcode'],
            Price::fromString($attributes['total_price']),
            (int) $attributes['discount_percent'],
            $attributes['warehouse_name'],
            $attributes['oblast'],
            (int) $attributes['income_id'],
            $attributes['odid'],
            (int) $attributes['nm_id'],
            $attributes['subject'],
            $attributes['category'],
            $attributes['brand'],
            (bool) ($attributes['is_cancel'] ?? false),
            isset($attributes['cancel_dt']) ? new DateTimeImmutable($attributes['cancel_dt']) : null,
            new DateTimeImmutable(),
            new DateTimeImmutable()
        );
    }

    public function getId(): OrderId { return $this->id; }
    public function getGNumber(): string { return $this->gNumber; }
    public function getDate(): DateTimeImmutable { return $this->date; }
    public function getLastChangeDate(): DateTimeImmutable { return $this->lastChangeDate; }
    public function getSupplierArticle(): string { return $this->supplierArticle; }
    public function getTechSize(): string { return $this->techSize; }
    public function getBarcode(): int { return $this->barcode; }
    public function getTotalPrice(): Price { return $this->totalPrice; }
    public function getDiscountPercent(): int { return $this->discountPercent; }
    public function getWarehouseName(): string { return $this->warehouseName; }
    public function getOblast(): string { return $this->oblast; }
    public function getIncomeId(): int { return $this->incomeId; }
    public function getOdid(): string { return $this->odid; }
    public function getNmId(): int { return $this->nmId; }
    public function getSubject(): string { return $this->subject; }
    public function getCategory(): string { return $this->category; }
    public function getBrand(): string { return $this->brand; }
    public function isCancel(): bool { return $this->isCancel; }
    public function getCancelDt(): ?DateTimeImmutable { return $this->cancelDt; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): DateTimeImmutable { return $this->updatedAt; }

    public function cancel(): void
    {
        $this->isCancel = true;
        $this->cancelDt = new DateTimeImmutable();
        $this->updatedAt = new DateTimeImmutable();
    }

    public function isInDateRange(DateTimeImmutable $start, DateTimeImmutable $end): bool
    {
        return $this->date >= $start && $this->date <= $end;
    }
}
