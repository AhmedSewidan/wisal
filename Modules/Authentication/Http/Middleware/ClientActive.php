<?php

namespace Modules\Authentication\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Closure;

class ClientActive extends Middleware
{
    public function handle($request, Closure $next, ...$guards)
    {
        if ( request()->user() && request()->user()->status == 0 ) {
            return response()->json([
                'status' => 0,
                'message' => __('status is pending'),
                'data' => [
                    'status' => 'pending'
                ]
            ], 403);
        }

        return $next($request);
    }
}