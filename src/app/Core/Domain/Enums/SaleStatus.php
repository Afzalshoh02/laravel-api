<?php

declare(strict_types=1);

namespace App\Core\Domain\Enums;

enum SaleStatus: string
{
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case PENDING = 'pending';
    case REFUNDED = 'refunded';

    public function isFinal(): bool
    {
        return in_array($this, [self::COMPLETED, self::CANCELLED, self::REFUNDED]);
    }

    public function canBeCancelled(): bool
    {
        return $this === self::PENDING;
    }
}
