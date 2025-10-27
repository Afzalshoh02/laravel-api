<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Http\Controllers\Api\V1;

use App\Core\Infrastructure\Http\Controllers\ApiController;
use App\Core\Application\CQRS\Queries\GetStocksQuery;
use App\Core\Application\DTO\StockFilterDTO;
use App\Core\Infrastructure\Http\Requests\GetStocksRequest;
use App\Core\Infrastructure\Http\Resources\StockResource;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

class StockController extends ApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/stocks",
     *     summary="Get list of stocks for current day",
     *     description="Returns paginated list of stocks for current day only. Max 500 records per request.",
     *     tags={"Stocks"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="dateFrom",
     *         in="query",
     *         required=true,
     *         description="Current date in Y-m-d format (only current day data available)",
     *         @OA\Schema(type="string", format="date", example="2024-10-24")
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         required=false,
     *         description="Page number for pagination",
     *         @OA\Schema(type="integer", minimum=1, default=1)
     *     ),
     *     @OA\Parameter(
     *         name="limit",
     *         in="query",
     *         required=false,
     *         description="Number of records per page (max 500)",
     *         @OA\Schema(type="integer", minimum=1, maximum=500, default=500)
     *     ),
     *     @OA\Parameter(
     *         name="key",
     *         in="query",
     *         required=true,
     *         description="API Key for authentication",
     *         @OA\Schema(type="string", example="your_secret_api_key_123")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Stock")),
     *             @OA\Property(property="meta", ref="#/components/schemas/PaginationMeta")
     *         )
     *     ),
     *     @OA\Response(
     *         response=403,
     *         description="Invalid API key"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function index(GetStocksRequest $request): JsonResponse
    {
        $filterDTO = StockFilterDTO::fromArray($request->validated());

        $query = new GetStocksQuery($filterDTO);
        $result = $this->queryBus->dispatch($query);

        return $this->paginatedResponse(
            StockResource::collection($result->data),
            $result->pagination
        );
    }
}
