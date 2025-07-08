<?php

namespace Modules\Apps\Http\Middleware;

use Closure;
use Modules\Apps\Entities\MobileVersion;
use Modules\Apps\Http\Controllers\Api\ApiController;

class ForceUpdateChecker
{
    public function handle($request, Closure $next)
    {
        
        return $next($request);
        $route = $request->route()->getName();
        
        if($route){
            $middleRoute = explode('.',$route);
            if(in_array($route,['api.chapters.download.resource','api.home.v2']) || (isset($middleRoute[1]) && $middleRoute[1] == 'auth')){

                return $next($request);
            }
        }

        $currentVersion = getCurrentMokbileVersion();

        if($currentVersion == null || optional($currentVersion)->system == 'ios'){

            return $next($request);
        }

        if($currentVersion){

            $lastVersion = MobileVersion::where(['production_status' => 1,'last_version' => 1,'system' => $currentVersion->system])->find($currentVersion->id);

            if($lastVersion || $currentVersion->production_status == 0){

                return $next($request);
            }
        }

        return (new ApiController)->error('request blocked');
    }

}
