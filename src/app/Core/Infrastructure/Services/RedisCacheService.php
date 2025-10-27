<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Services;

use App\Core\Domain\Interfaces\Services\CacheServiceInterface;
use Illuminate\Support\Facades\Cache;

class RedisCacheService implements CacheServiceInterface
{
    public function get(string $key): mixed
    {
        return Cache::get($key);
    }

    public function put(string $key, mixed $value, int $ttl = 3600): void
    {
        Cache::put($key, $value, $ttl);
    }

    public function forget(string $key): void
    {
        Cache::forget($key);
    }

    public function remember(string $key, int $ttl, callable $callback): mixed
    {
        return Cache::remember($key, $ttl, $callback);
    }
}
