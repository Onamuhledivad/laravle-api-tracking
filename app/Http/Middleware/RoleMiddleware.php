<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'statusCode' => 401,
                'message' => 'No autenticado.',
                'errors' => null
            ], 401);
        }

        $allowedRoles = collect($roles);

        if (!$allowedRoles->contains($user->role->value)) {
            return response()->json([
                'success' => false,
                'statusCode' => 403,
                'message' => 'No tienes permisos para acceder a este recurso.',
                'errors' => null,
            ], 403);
        }

        return $next($request);
    }
}
