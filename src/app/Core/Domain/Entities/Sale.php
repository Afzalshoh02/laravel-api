<?php

declare(strict_types=1);

namespace App\Core\Domain\Entities;

use App\Core\Domain\ValueObjects\SaleId;
use App\Core\Domain\ValueObjects\Price;
use DateTimeImmutable;

class Sale
{
    private function __construct(
        private SaleId $id,
        private string $gNumber,
        private DateTimeImmutable $date,
        private DateTimeImmutable $lastChangeDate,
        private string $supplierArticle,
        private string $techSize,
        private int $barcode,
        private Price $totalPrice,
        private ?Price $discountPercent,
        private bool $isSupply,
        private bool $isRealization,
        private ?Price $promoCodeDiscount,
        private string $warehouseName,
        private string $countryName,
        private string $oblastOkrugName,
        private string $regionName,
        private int $incomeId,
        private string $saleId,
        private ?int $odid,
        private string $spp,
        private Price $forPay,
        private Price $finishedPrice,
        private Price $priceWithDisc,
        private int $nmId,
        private string $subject,
        private string $category,
        private string $brand,
        private ?bool $isStorno,
        private DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt
    ) {}

    public static function create(array $attributes): self
    {
        return new self(
            SaleId::generate(),
            $attributes['g_number'],
            new DateTimeImmutable($attributes['date']),
            new DateTimeImmutable($attributes['last_change_date']),
            $attributes['supplier_article'],
            $attributes['tech_size'],
            (int) $attributes['barcode'],
            Price::fromString($attributes['total_price']),
            isset($attributes['discount_percent']) ? Price::fromString($attributes['discount_percent']) : null,
            (bool) $attributes['is_supply'],
            (bool) $attributes['is_realization'],
            isset($attributes['promo_code_discount']) ? Price::fromString($attributes['promo_code_discount']) : null,
            $attributes['warehouse_name'],
            $attributes['country_name'],
            $attributes['oblast_okrug_name'],
            $attributes['region_name'],
            (int) $attributes['income_id'],
            $attributes['sale_id'],
            isset($attributes['odid']) ? (int) $attributes['odid'] : null,
            $attributes['spp'],
            Price::fromString($attributes['for_pay']),
            Price::fromString($attributes['finished_price']),
            Price::fromString($attributes['price_with_disc']),
            (int) $attributes['nm_id'],
            $attributes['subject'],
            $attributes['category'],
            $attributes['brand'],
            isset($attributes['is_storno']) ? (bool) $attributes['is_storno'] : null,
            new DateTimeImmutable(),
            new DateTimeImmutable()
        );
    }

    public function getId(): SaleId { return $this->id; }
    public function getGNumber(): string { return $this->gNumber; }
    public function getDate(): DateTimeImmutable { return $this->date; }
    public function getLastChangeDate(): DateTimeImmutable { return $this->lastChangeDate; }
    public function getSupplierArticle(): string { return $this->supplierArticle; }
    public function getTechSize(): string { return $this->techSize; }
    public function getBarcode(): int { return $this->barcode; }
    public function getTotalPrice(): Price { return $this->totalPrice; }
    public function getDiscountPercent(): ?Price { return $this->discountPercent; }
    public function isSupply(): bool { return $this->isSupply; }
    public function isRealization(): bool { return $this->isRealization; }
    public function getPromoCodeDiscount(): ?Price { return $this->promoCodeDiscount; }
    public function getWarehouseName(): string { return $this->warehouseName; }
    public function getCountryName(): string { return $this->countryName; }
    public function getOblastOkrugName(): string { return $this->oblastOkrugName; }
    public function getRegionName(): string { return $this->regionName; }
    public function getIncomeId(): int { return $this->incomeId; }
    public function getSaleId(): string { return $this->saleId; }
    public function getOdid(): ?int { return $this->odid; }
    public function getSpp(): string { return $this->spp; }
    public function getForPay(): Price { return $this->forPay; }
    public function getFinishedPrice(): Price { return $this->finishedPrice; }
    public function getPriceWithDisc(): Price { return $this->priceWithDisc; }
    public function getNmId(): int { return $this->nmId; }
    public function getSubject(): string { return $this->subject; }
    public function getCategory(): string { return $this->category; }
    public function getBrand(): string { return $this->brand; }
    public function getIsStorno(): ?bool { return $this->isStorno; }
    public function getCreatedAt(): DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): DateTimeImmutable { return $this->updatedAt; }

    public function isFromWarehouse(string $warehouseName): bool
    {
        return $this->warehouseName === $warehouseName;
    }

    public function isInDateRange(DateTimeImmutable $start, DateTimeImmutable $end): bool
    {
        return $this->date >= $start && $this->date <= $end;
    }
}
