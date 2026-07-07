<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTokenIsValid
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if($request->input('auth_token') !== 'blog-api-key') {
            return response()->json([
                "message" => "Mk tver ey ah jmr tv rigister hov",
            ], Response::HTTP_UNAUTHORIZED); 
        }
        return $next($request);
    }
}
