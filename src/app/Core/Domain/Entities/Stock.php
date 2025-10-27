<?php

declare(strict_types=1);

namespace App\Core\Domain\Entities;

use App\Core\Domain\ValueObjects\StockId;
use App\Core\Domain\ValueObjects\Price;
use DateTimeImmutable;

class Stock
{
    private function __construct(
        private StockId $id,
        private DateTimeImmutable $date,
        private DateTimeImmutable $lastChangeDate,
        private string $supplierArticle,
        private string $techSize,
        private int $barcode,
        private int $quantity,
        private bool $isSupply,
        private bool $isRealization,
        private int $quantityFull,
        private string $warehouseName,
        private int $inWayToClient,
        private int $inWayFromClient,
        private int $nmId,
        private string $subject,
        private string $category,
        private string $brand,
        private int $scCode,
        private Price $price,
        private Price $discount,
        private DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt
    ) {}

    public static function create(array $attributes): self
    {
        return new self(
            StockId::generate(),
            new DateTimeImmutable($attributes['date']),
            new DateTimeImmutable($attributes['last_change_date']),
            $attributes['supplier_article'],
            $attributes['tech_size'],
            (int) $attributes['barcode'],
            (int) $attributes['quantity'],
            (bool) $attributes['is_supply'],
            (bool) $attributes['is_realization'],
            (int) $attributes['quantity_full'],
            $attributes['warehouse_name'],
            (int) $attributes['in_way_to_client'],
            (int) $attributes['in_way_from_client'],
            (int) $attributes['nm_id'],
            $attributes['subject'],
            $attributes['category'],
            $attributes['brand'],
            (int) $attributes['sc_code'],
            Price::fromString($attributes['price']),
            Price::fromString($attributes['discount']),
            new DateTimeImmutable(),
            new DateTimeImmutable()
        );
    }

    public function getId(): StockId { return $this->id; }
    public function getDate(): DateTimeImmutable { return $this->date; }
    public function getLastChangeDate(): DateTimeImmutable { return $this->lastChangeDate; }
    public function getSupplierArticle(): string { return $this->supplierArticle; }
    public function getTechSize(): string { return $this->techSize; }
    public function getBarcode(): int { return $this->barcode; }
    public function getQuantity(): int { return $this->quantity; }
    public function isSupply(): bool { return $this->isSupply; }
    public function isRealization(): bool { return $this->isRealization; }
    public function getQuantityFull(): int { return $this->quantityFull; }
    public function getWarehouseName(): string { return $this->warehouseName; }
    public function getInWayToClient(): int { return $this->inWayToClient; }
    public function getInWayFromClient(): int { return $this->inWayFromClient; }
    public function getNmId(): int { return $this->nmId; }
    public function getSubject(): string { return $this->subject; }
    public function getCategory(): string { return $this->category; }
    public function getBrand(): string { return $this->brand; }
    public function getScCode(): int { return $this->scCode; }
    public function getPrice(): Price { return $this->price; }
    public function getDiscount(): Price { return $this->discount; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): DateTimeImmutable { return $this->updatedAt; }

    public function isAvailable(): bool
    {
        return $this->quantity > 0;
    }

    public function updateQuantity(int $newQuantity): void
    {
        $this->quantity = $newQuantity;
        $this->updatedAt = new DateTimeImmutable();
    }
}
