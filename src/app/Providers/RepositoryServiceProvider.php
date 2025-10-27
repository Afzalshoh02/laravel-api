<?php

declare(strict_types=1);

namespace App\Providers;

use App\Core\Domain\Interfaces\Repositories\SaleRepositoryInterface;
use App\Core\Infrastructure\Repositories\EloquentSaleRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        //
    }
}
