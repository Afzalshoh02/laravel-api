<?php

declare(strict_types=1);

namespace App\Core\Domain\Interfaces\Services;

interface CacheServiceInterface
{
    public function get(string $key): mixed;

    public function put(string $key, mixed $value, int $ttl = 3600): void;

    public function forget(string $key): void;

    public function remember(string $key, int $ttl, callable $callback): mixed;
}
