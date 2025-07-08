<?php

namespace Modules\Apps\Repositories\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Modules\Apps\Entities\CustomSectionValue;
use Modules\Core\Repositories\Dashboard\CrudRepository;
use Spatie\ResponseCache\Facades\ResponseCache;

class CustomSectionValueRepository extends CrudRepository
{
    

    public function __construct()
    {
        parent::__construct(CustomSectionValue::class);

        $this->fileAttribute = [
            'img' => 'img',
        ];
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
        if($request->custom_section_id){
            $query->where('custom_section_id',$request->custom_section_id);
        }
        return $query;
    }
    

    /**
     * Model update call back function
     *
     * @param mixed $model
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function modelUpdated($model, $request): void
    {
        $model->refresh();
        $section = $model->section;
        
        $section->order = $request->order;
        $section->save();
        ResponseCache::clear(['api-pages']);
        Artisan::call('cache:clear');
    }

    public function modelCreated($model, $request, $is_created = true): void
    {
        ResponseCache::clear(['api-pages']);
        Artisan::call('cache:clear');
    }
}
