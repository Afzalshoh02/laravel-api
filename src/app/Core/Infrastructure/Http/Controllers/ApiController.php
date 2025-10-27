<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Http\Controllers;

use App\Core\Application\CQRS\QueryBus;
use App\Core\Application\DTO\PaginationDTO;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Routing\Controller as BaseController;

class ApiController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function __construct(
        protected QueryBus $queryBus
    ) {}

    protected function successResponse($data, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function paginatedResponse(ResourceCollection $resource, PaginationDTO $pagination): JsonResponse
    {
        return response()->json([
            'data' => $resource->collection,
            'meta' => $pagination->toArray(),
        ]);
    }

    protected function errorResponse(string $message, int $code = 400, array $errors = []): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}
