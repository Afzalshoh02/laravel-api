<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Repositories;

use App\Core\Domain\Interfaces\Repositories\IncomeRepositoryInterface;
use App\Core\Domain\Entities\Income;
use App\Core\Domain\ValueObjects\IncomeId;
use App\Core\Application\DTO\IncomeFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;
use App\Core\Application\DTO\PaginationDTO;
use App\Core\Infrastructure\Eloquent\Models\Income as IncomeModel;

class EloquentIncomeRepository implements IncomeRepositoryInterface
{
    public function findById(IncomeId $id): ?Income
    {
        $model = IncomeModel::find($id->getValue());
        return $model ? $this->mapToEntity($model) : null;
    }

    public function findByFilter(IncomeFilterDTO $filter): PaginatedResponseDTO
    {
        $query = IncomeModel::query();

        $query->whereBetween('date', [
            $filter->dateFrom->format('Y-m-d'),
            $filter->dateTo->format('Y-m-d')
        ]);

        $query->orderBy('date', 'desc')
            ->orderBy('income_id', 'desc');

        $paginator = $query->paginate(
            $filter->limit,
            ['*'],
            'page',
            $filter->page
        );

        $data = $paginator->getCollection()->map(
            fn(IncomeModel $model) => $model->toArray()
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

    public function save(Income $income): void
    {
    }

    public function delete(Income $income): void
    {
    }

    public function getTotalIncomeByDateRange(IncomeFilterDTO $filter): float
    {
        return (float) IncomeModel::whereBetween('date', [
            $filter->dateFrom->format('Y-m-d'),
            $filter->dateTo->format('Y-m-d')
        ])->sum('total_price');
    }

    private function mapToEntity(IncomeModel $model): Income
    {
        return Income::create($model->toArray());
    }
}
