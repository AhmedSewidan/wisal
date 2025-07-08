<?php

namespace Modules\Authentication\Http\Middleware;

use Closure;

class ApiAccess
{
    public function handle($request, Closure $next, $guard = null)
    {
        if ( request()->user() && request()->user()->block_status == 1 ) {
            return response()->json([
                'status' => 0,
                'message' => __("You have been blocked, You can't do and action"),
                'data' => [
                    'status' => 'blocked'
                ]
            ], 403);
        }

        return $next($request);
    }
}
