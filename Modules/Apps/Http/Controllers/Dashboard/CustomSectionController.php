<?php

namespace Modules\Apps\Http\Controllers\Dashboard;

use Illuminate\Routing\Controller;
use Modules\Core\Traits\Dashboard\CrudDashboardController;

class CustomSectionController extends Controller
{
    use CrudDashboardController;


    public function index()
    {
        $model = $this->model;

        $items = $this->repository->QueryTable(request())->get();
        return $this->view('index',compact('model','items'));
    }

    public function showSectionByName($name){
        return view("apps::dashboard.components.sections.$name");
    }
}
