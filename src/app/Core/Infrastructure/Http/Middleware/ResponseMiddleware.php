<?php

declare(strict_types=1);

namespace App\Core\Infrastructure\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ResponseMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($response instanceof JsonResponse) {
            $response->header('Content-Type', 'application/json');
        }

        return $response;
    }
}
