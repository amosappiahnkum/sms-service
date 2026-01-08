<?php

namespace App\Http\Middleware;

use App\Models\App;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApp
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->bearerToken();

        $app = App::where('api_key', $key)->where('active', true)->first();

        if (! $app) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $request->merge(['app' => $app]);

        return $next($request);
    }
}
