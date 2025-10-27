<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Http\Controllers\Api\V1;

use App\Core\Infrastructure\Http\Controllers\ApiController;
use App\Core\Application\CQRS\Queries\GetSalesQuery;
use App\Core\Application\DTO\SaleFilterDTO;
use App\Core\Infrastructure\Http\Requests\GetSalesRequest;
use App\Core\Infrastructure\Http\Resources\SaleResource;
use Illuminate\Http\JsonResponse;
use OpenApi\Annotations as OA;

class SaleController extends ApiController
{
    /**
     * @OA\Get(
     *     path="/api/v1/sales",
     *     summary="Get list of sales",
     *     description="Returns paginated list of sales with date filtering. Max 500 records per request.",
     *     tags={"Sales"},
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
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Sale")),
     *             @OA\Property(property="meta", ref="#/components/schemas/PaginationMeta")
     *         )
     *     ),
     *     @OA\Response(
     *         response=403,
     *         description="Invalid API key",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Invalid or missing API key")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     */
    public function index(GetSalesRequest $request): JsonResponse
    {
        $filterDTO = SaleFilterDTO::fromArray($request->validated());

        $query = new GetSalesQuery($filterDTO);
        $result = $this->queryBus->dispatch($query);

        return $this->paginatedResponse(
            SaleResource::collection($result->data),
            $result->pagination
        );
    }
}
