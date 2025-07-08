<?php

namespace Modules\Catalog\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Core\Traits\Dashboard\CrudDashboardController;
use Modules\Core\Traits\DataTable;

class FeedbackController extends Controller
{

    use CrudDashboardController{
        CrudDashboardController::__construct as CrudConstruct;
    }
    public function __construct()
    {
        $this->CrudConstruct();
        $this->setViewPath('catalog::dashboard.feedbacks');
    }

    public function requestsDatatable(Request $request)
    {
        return $this->repository->requestsQueryTable($request)->get();
    }
}
