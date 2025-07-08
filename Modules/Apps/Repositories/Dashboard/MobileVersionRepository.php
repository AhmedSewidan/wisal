<?php

namespace Modules\Apps\Repositories\Dashboard;

use Modules\Apps\Entities\MobileVersion;
use Modules\Core\Repositories\Dashboard\CrudRepository;
use Modules\Core\Traits\Api\Cache\Cache;

class MobileVersionRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(new MobileVersion());

        $this->statusAttribute = ['production_status','last_version'];
    }

    /**
     * Append custom filter
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function appendSearch(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {
        $query->orWhere('system', 'like', '%' . $request->input('search') . '%')
            ->orWhere('version', 'like', '%' . $request->input('search') . '%');

        return $query;
    }

    public function modelCreated($model, $request, $is_created = true): void
    {
        if($model->last_version){

            MobileVersion::where('id','!=' , $model->id)->where('system',$model->system)->update(['last_version' => false]);
            
        }

        //TODO Cache::flush('versions');
        
        parent::modelCreated($model, $request, $is_created);
    }

    public function modelUpdated($model, $request): void
    {
        
        
        //TODO Cache::flush('versions');
        if($model->last_version){

            MobileVersion::where('id','!=' , $model->id)->where('system',$model->system)->update(['last_version' => false]);
            
        }

        parent::modelUpdated($model, $request);
    }
}
