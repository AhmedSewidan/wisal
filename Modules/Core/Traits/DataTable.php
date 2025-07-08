<?php

namespace Modules\Core\Traits;

trait DataTable
{
    // DataTable Methods
    public static function drawTable($request, $query)
    {
        // $counter = $query->count();

        // $output['recordsTotal'] = $counter;
        $output['draw'] = intval($request->input('draw'));

        // Get Data
        $models = $query;

        if($request->order_by){
            
            $models = $models->orderBy($request->order_by, $request->order_dir??'asc');
        }else{
            $models = $models->latest();
        }

        $models = $models->paginate($request->input('length', 10));

        $output['data'] = $models;

        return $output;
    }
}
