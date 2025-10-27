<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->key === env('API_KEY')) {
            return $next($request);
        }

        throw new HttpResponseException(
            new Response(
                json_encode(['error' => 'Token invalid or empty']),
                403, [
                'Content-Type' => 'application/json'
            ])
        );
    }
}
