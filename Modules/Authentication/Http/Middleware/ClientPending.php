<?php

namespace Modules\Authentication\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Closure;

class ClientPending extends Middleware
{
    public function handle($request, Closure $next, ...$guards)
    {
        if ( request()->user() && request()->user()->status == 1 ) {
            return response()->json([
                'status' => 0,
                'message' => __('status is active'),
                'data' => [
                    'status' => 'active',
                ]
            ], 403);
        }

        return $next($request);
    }
}