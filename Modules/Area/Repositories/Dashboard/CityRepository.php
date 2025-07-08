<?php

namespace Modules\Area\Repositories\Dashboard;

use Modules\Core\Repositories\Dashboard\CrudRepository;

class CityRepository extends CrudRepository
{


    /**
     * Append custom filter
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function appendFilter(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {
       if($request->country_id){
              $query->where("country_id", $request->country_id);
       }
       
       return $query;
    }

}
