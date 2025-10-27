<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Http\Middleware;

use App\Exceptions\UnauthorizedException;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ApiKeyMiddleware
{
    public function handle(Request $request, Closure $next): JsonResponse
    {
        $apiKey = $request->get('key');
        $validApiKey = config('services.api.key');

        if (!$apiKey || $apiKey !== $validApiKey) {
            throw new UnauthorizedException('Invalid or missing API key');
        }

        return $next($request);
    }
}
