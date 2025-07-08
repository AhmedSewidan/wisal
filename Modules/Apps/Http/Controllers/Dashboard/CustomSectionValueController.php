<?php

namespace Modules\Apps\Http\Controllers\Dashboard;

use Illuminate\Routing\Controller;
use Modules\Apps\Entities\CustomSection;
use Modules\Core\Traits\Dashboard\CrudDashboardController;

class CustomSectionValueController extends Controller
{
    use CrudDashboardController;

    public function index()
    {
        $model = $this->model;

        $section = CustomSection::findOrFail(request()->custom_section_id);
        
        return $this->view('index',compact('model','section'));
    }

    public function edit($id)
    {
        $model = $this->repository->findById($id);
        $section = CustomSection::findOrFail($model->custom_section_id);

        return $this->view('edit', compact('model','section'));
    }
}
