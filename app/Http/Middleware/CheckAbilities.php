<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAbilities
{
    public function handle(Request $request, Closure $next, ...$abilities): Response
    {
        $user = $request->user();
        
        if (!$user || !$user->tokenCan($abilities)) {
            return response()->json(['message' => 'Insufficient permissions'], 403);
        }
        
        return $next($request);
    }
}
