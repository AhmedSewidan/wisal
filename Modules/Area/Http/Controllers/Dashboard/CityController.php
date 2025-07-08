<?php

namespace Modules\Area\Http\Controllers\Dashboard;

use Illuminate\Routing\Controller;
use Modules\Area\Entities\Country;
use Modules\Core\Traits\Dashboard\CrudDashboardController;

class CityController extends Controller
{
    use CrudDashboardController;
    
    public function index()
    {
        $model = $this->model;
        $country  = request()->country_id ? Country::find(request()->country_id) :null;
        return $this->view('index',compact('model','country'));
    }

}
