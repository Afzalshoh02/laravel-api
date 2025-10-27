<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Repositories;

use App\Core\Domain\Interfaces\Repositories\StockRepositoryInterface;
use App\Core\Domain\Entities\Stock;
use App\Core\Domain\ValueObjects\StockId;
use App\Core\Application\DTO\StockFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;
use App\Core\Application\DTO\PaginationDTO;
use App\Core\Infrastructure\Eloquent\Models\Stock as StockModel;

class EloquentStockRepository implements StockRepositoryInterface
{
    public function findById(StockId $id): ?Stock
    {
        $model = StockModel::find($id->getValue());
        return $model ? $this->mapToEntity($model) : null;
    }

    public function findByFilter(StockFilterDTO $filter): PaginatedResponseDTO
    {
        $query = StockModel::query();

        $query->whereDate('date', $filter->dateFrom->format('Y-m-d'));

        $query->orderBy('warehouse_name')
            ->orderBy('nm_id');

        $paginator = $query->paginate(
            $filter->limit,
            ['*'],
            'page',
            $filter->page
        );

        $data = $paginator->getCollection()->map(
            fn(StockModel $model) => $model->toArray()
        )->toArray();

        $paginationDTO = new PaginationDTO(
            currentPage: $paginator->currentPage(),
            perPage: $paginator->perPage(),
            total: $paginator->total(),
            lastPage: $paginator->lastPage(),
            firstPageUrl: $paginator->url(1),
            lastPageUrl: $paginator->url($paginator->lastPage()),
            nextPageUrl: $paginator->nextPageUrl(),
            prevPageUrl: $paginator->previousPageUrl()
        );

        return new PaginatedResponseDTO($data, $paginationDTO);
    }

    public function save(Stock $stock): void
    {
    }

    public function delete(Stock $stock): void
    {
    }

    public function getTotalQuantityByWarehouse(string $warehouseName): int
    {
        return StockModel::where('warehouse_name', $warehouseName)
            ->sum('quantity');
    }

    private function mapToEntity(StockModel $model): Stock
    {
        return Stock::create($model->toArray());
    }
}
