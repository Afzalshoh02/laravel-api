<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Http\Controllers\Api\V1;

use App\Core\Infrastructure\Http\Controllers\ApiController;
use App\Core\Application\CQRS\Queries\GetIncomesQuery;
use App\Core\Application\DTO\IncomeFilterDTO;
use App\Core\Infrastructure\Http\Requests\GetIncomesRequest;
use App\Core\Infrastructure\Http\Resources\IncomeResource;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

class IncomeController extends ApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/incomes",
     *     summary="Get list of incomes",
     *     description="Returns paginated list of incomes with date filtering. Max 500 records per request.",
     *     tags={"Incomes"},
     *     security={{"apiKey": {}}},
     *     @OA\Parameter(
     *         name="dateFrom",
     *         in="query",
     *         required=true,
     *         description="Start date in Y-m-d format",
     *         @OA\Schema(type="string", format="date", example="2024-01-01")
     *     ),
     *     @OA\Parameter(
     *         name="dateTo",
     *         in="query",
     *         required=true,
     *         description="End date in Y-m-d format",
     *         @OA\Schema(type="string", format="date", example="2024-12-31")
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
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Income")),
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
    public function index(GetIncomesRequest $request): JsonResponse
    {
        $filterDTO = IncomeFilterDTO::fromArray($request->validated());

        $query = new GetIncomesQuery($filterDTO);
        $result = $this->queryBus->dispatch($query);

        return $this->paginatedResponse(
            IncomeResource::collection($result->data),
            $result->pagination
        );
    }
}
