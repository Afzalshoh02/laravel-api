<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Repositories;

use App\Core\Domain\Interfaces\Repositories\OrderRepositoryInterface;
use App\Core\Domain\Entities\Order;
use App\Core\Domain\ValueObjects\OrderId;
use App\Core\Application\DTO\OrderFilterDTO;
use App\Core\Application\DTO\PaginatedResponseDTO;
use App\Core\Application\DTO\PaginationDTO;
use App\Core\Infrastructure\Eloquent\Models\Order as OrderModel;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function findById(OrderId $id): ?Order
    {
        $model = OrderModel::find($id->getValue());
        return $model ? $this->mapToEntity($model) : null;
    }

    public function findByFilter(OrderFilterDTO $filter): PaginatedResponseDTO
    {
        $query = OrderModel::query();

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
            fn(OrderModel $model) => $model->toArray()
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

    public function save(Order $order): void
    {
    }

    public function delete(Order $order): void
    {
    }

    public function getTotalOrdersByDateRange(OrderFilterDTO $filter): int
    {
        return OrderModel::whereBetween('date', [
            $filter->dateFrom->format('Y-m-d'),
            $filter->dateTo->format('Y-m-d')
        ])->count();
    }

    private function mapToEntity(OrderModel $model): Order
    {
        return Order::create($model->toArray());
    }
}
