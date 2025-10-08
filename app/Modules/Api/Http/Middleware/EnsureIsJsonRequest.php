<?php

declare(strict_types=1);

namespace Modules\Api\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsJsonRequest
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isJson()
            &&
            ($request->hasHeader('accept') && str_contains($request->header('accept'), 'application/json'))) {
            return $next($request);
        }

        return response()->json(['error' => 'wrong format'], 422);
    }
}