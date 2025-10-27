<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Repositories;

use App\Core\Domain\Interfaces\Repositories\SaleRepositoryInterface;
use App\Core\Domain\Entities\Sale;
use App\Core\Domain\ValueObjects\SaleId;
use App\Core\Application\DTO\SaleFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;
use App\Core\Application\DTO\PaginationDTO;
use App\Core\Infrastructure\Eloquent\Models\Sale as SaleModel;

class EloquentSaleRepository implements SaleRepositoryInterface
{
    public function findById(SaleId $id): ?Sale
    {
        $model = SaleModel::find($id->getValue());

        return $model ? $this->mapToEntity($model) : null;
    }

    public function findByFilter(SaleFilterDTO $filter): PaginatedResponseDTO
    {
        $query = SaleModel::query();

        $query->whereBetween('date', [
            $filter->dateFrom->format('Y-m-d'),
            $filter->dateTo->format('Y-m-d')
        ]);

        $query->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc');

        $paginator = $query->paginate(
            $filter->limit,
            ['*'],
            'page',
            $filter->page
        );

        $data = $paginator->getCollection()->map(
            fn(SaleModel $model) => $model->toArray()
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


    public function save(Sale $sale): void
    {
    }

    public function delete(Sale $sale): void
    {
    }
    public function getTotalSalesByDateRange(SaleFilterDTO $filter): float
    {
        return (float) SaleModel::whereBetween('date', [
            $filter->dateFrom->format('Y-m-d'),
            $filter->dateTo->format('Y-m-d')
        ])->sum('total_price');
    }

    private function mapToEntity(SaleModel $model): Sale
    {
        return Sale::create($model->toArray());
    }
}
