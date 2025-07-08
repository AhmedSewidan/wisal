<?php

namespace Modules\Area\Repositories\Dashboard;

use Modules\Core\Repositories\Dashboard\CrudRepository;
use Illuminate\Http\Request;

class CountryRepository extends CrudRepository
{
    

    /**
     * Prepare Data before save or edir
     *
     * @param array $data
     * @param \Illuminate\Http\Request $request
     * @param boolean $is_create
     * @param object $model
     * @return array
     */
    public function prepareData(array $data, Request $request, $is_create = true,$model = null): array
    {
        $data['name'] = $request->title;
        return $data;
    }

    /**
     * Append custom filter
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function appendFilter(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {
        $query->orderBy('sort','desc');
        return $query;
    }
}
