<?php

namespace Modules\Authentication\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Closure;

class ClientVerified extends Middleware
{
    public function handle($request, Closure $next, ...$guards)
    {
        if ( request()->user() && !request()->user()->is_verified ) {
            return response()->json([
                'status' => 0,
                'message' => __('Acount is unverified'),
            ], 403);
        }

        return $next($request);
    }
}