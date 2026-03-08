<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
     /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Check if the authenticated user has the required role
        if (auth('sanctum')->check() && auth('sanctum')->user()->role === $role) {
            return $next($request);
        }

        // If unauthorized, return a 403 Forbidden response
        return response()->json(['message' => 'Unauthorized'], Response::HTTP_FORBIDDEN);
    }
}
