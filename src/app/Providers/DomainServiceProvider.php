<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Core\Domain\Interfaces\Repositories\SaleRepositoryInterface;
use App\Core\Domain\Interfaces\Repositories\OrderRepositoryInterface;
use App\Core\Domain\Interfaces\Repositories\StockRepositoryInterface;
use App\Core\Domain\Interfaces\Repositories\IncomeRepositoryInterface;
use App\Core\Domain\Interfaces\Services\CacheServiceInterface;
use App\Core\Infrastructure\Repositories\EloquentSaleRepository;
use App\Core\Infrastructure\Repositories\EloquentOrderRepository;
use App\Core\Infrastructure\Repositories\EloquentStockRepository;
use App\Core\Infrastructure\Repositories\EloquentIncomeRepository;
use App\Core\Infrastructure\Services\RedisCacheService;
use App\Core\Application\CQRS\QueryBus;
use App\Core\Application\CQRS\Queries\GetSalesQueryHandler;
use App\Core\Application\CQRS\Queries\GetOrdersQueryHandler;
use App\Core\Application\CQRS\Queries\GetStocksQueryHandler;
use App\Core\Application\CQRS\Queries\GetIncomesQueryHandler;
use App\Core\Application\Services\SaleService;
use App\Core\Application\Services\OrderService;
use App\Core\Application\Services\StockService;
use App\Core\Application\Services\IncomeService;

class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(QueryBus::class, function ($app) {
            return new QueryBus($app);
        });

        $this->app->bind(SaleRepositoryInterface::class, EloquentSaleRepository::class);
        $this->app->bind(OrderRepositoryInterface::class, EloquentOrderRepository::class);
        $this->app->bind(StockRepositoryInterface::class, EloquentStockRepository::class);
        $this->app->bind(IncomeRepositoryInterface::class, EloquentIncomeRepository::class);

        $this->app->bind(CacheServiceInterface::class, RedisCacheService::class);

        $this->app->bind(SaleService::class, function ($app) {
            return new SaleService(
                $app->make(SaleRepositoryInterface::class),
                $app->make(CacheServiceInterface::class)
            );
        });

        $this->app->bind(OrderService::class, function ($app) {
            return new OrderService(
                $app->make(OrderRepositoryInterface::class),
                $app->make(CacheServiceInterface::class)
            );
        });

        $this->app->bind(StockService::class, function ($app) {
            return new StockService(
                $app->make(StockRepositoryInterface::class),
                $app->make(CacheServiceInterface::class)
            );
        });

        $this->app->bind(IncomeService::class, function ($app) {
            return new IncomeService(
                $app->make(IncomeRepositoryInterface::class),
                $app->make(CacheServiceInterface::class)
            );
        });

        $this->app->bind(GetSalesQueryHandler::class, function ($app) {
            return new GetSalesQueryHandler(
                $app->make(SaleService::class)
            );
        });

        $this->app->bind(GetOrdersQueryHandler::class, function ($app) {
            return new GetOrdersQueryHandler(
                $app->make(OrderService::class)
            );
        });

        $this->app->bind(GetStocksQueryHandler::class, function ($app) {
            return new GetStocksQueryHandler(
                $app->make(StockService::class)
            );
        });

        $this->app->bind(GetIncomesQueryHandler::class, function ($app) {
            return new GetIncomesQueryHandler(
                $app->make(IncomeService::class)
            );
        });
    }

    public function boot(): void
    {
        //
    }
}
