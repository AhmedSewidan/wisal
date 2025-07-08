<?php

namespace Modules\Apps\Repositories\Api;

use Illuminate\Http\Request;
use Modules\Apps\Entities\AppHome;
use Modules\Apps\Entities\Home;

class HomeRepository
{
    private $model;
    private $appHome;

    function __construct(Home $model,AppHome $appHome)
    {
        $this->model = $model;
        $this->appHome = $appHome;
    }

    public function getAll(Request $request)
    {
        $records = $this->model->active()->has('courses')->orderBy('order')->get();
        return $records;
    }

    public function getPaginated(Request $request)
    {
        $records = $this->model->active()->has('courses')->orderBy('order')->paginate($request->pagination ?? 5);
        return $records;
    }

    public function getDynamicHome(Request $request,$order = 'order', $sort = 'asc')
    {
        return $this->appHome->active()->Published()->orderBy($order,$sort)->paginate(6,['id','type','title','short_title','description','classes','display_type','grid_columns_count']);
    }
}
