<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use App\Enums\UserRole;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle($request, Closure $next)
    {
        if ($request->user()->role !== UserRole::ADMIN) {
            return response()->json([
                'success' => false,
                'statusCode' => 403,
                'message' => 'No autorizado.',
                'errors' => null
            ], 403);
        }

        return $next($request);
    }
}
