<?php

namespace App\Core\Infrastructure\Http\Swagger;

/**
 * @OA\Info(
 *     title="Laravel Enterprise API Documentation",
 *     version="1.0.0",
 *     description="Enterprise API documentation for Laravel application with Clean Architecture",
 *     @OA\Contact(
 *         email="admin@example.com",
 *         name="API Support"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Local Development Server"
 * )
 *
 * @OA\Server(
 *     url="https://api.yourdomain.com",
 *     description="Production Server"
 * )
 *
 * @OA\Tag(
 *     name="Sales",
 *     description="Sales management endpoints"
 * )
 *
 * @OA\Tag(
 *     name="Orders",
 *     description="Orders management endpoints"
 * )
 *
 * @OA\Tag(
 *     name="Stocks",
 *     description="Stocks management endpoints"
 * )
 *
 * @OA\Tag(
 *     name="Incomes",
 *     description="Incomes management endpoints"
 * )
 *
 * @OA\ExternalDocumentation(
 *     description="Find out more about this API",
 *     url="https://github.com/your-repo/laravel-enterprise-api"
 * )
 *
 * @OA\Schema(
 *     schema="PaginationMeta",
 *     type="object",
 *     @OA\Property(property="current_page", type="integer", example=1),
 *     @OA\Property(property="from", type="integer", example=1),
 *     @OA\Property(property="last_page", type="integer", example=10),
 *     @OA\Property(property="links", type="array", @OA\Items(type="object")),
 *     @OA\Property(property="path", type="string", example="http://localhost:8000/api/v1/sales"),
 *     @OA\Property(property="per_page", type="integer", example=500),
 *     @OA\Property(property="to", type="integer", example=500),
 *     @OA\Property(property="total", type="integer", example=5000)
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="apiKey",
 *     type="apiKey",
 *     in="query",
 *     name="key"
 * )
 */
class SwaggerDocumentation
{
}
