<?php

declare(strict_types=1);

namespace App\Core\Domain\ValueObjects;

use InvalidArgumentException;

class Price
{
    private function __construct(private float $value)
    {
        if ($value < 0) {
            throw new InvalidArgumentException("Price cannot be negative: {$value}");
        }
    }

    public static function fromFloat(float $value): self
    {
        return new self($value);
    }

    public static function fromString(string $value): self
    {
        $floatValue = (float) $value;
        return new self($floatValue);
    }

    public function getValue(): float
    {
        return $this->value;
    }

    public function add(self $other): self
    {
        return new self($this->value + $other->value);
    }

    public function subtract(self $other): self
    {
        return new self($this->value - $other->value);
    }

    public function multiply(float $multiplier): self
    {
        return new self($this->value * $multiplier);
    }

    public function format(): string
    {
        return number_format($this->value, 2, '.', '');
    }

    public function equals(self $other): bool
    {
        return abs($this->value - $other->value) < PHP_FLOAT_EPSILON;
    }

    public function __toString(): string
    {
        return $this->format();
    }
}
