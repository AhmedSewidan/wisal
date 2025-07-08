<?php

namespace Modules\Apps\Http\Controllers\Dashboard;

use Illuminate\Routing\Controller;
use Modules\Core\Traits\Dashboard\CrudDashboardController;

class DeviceCheckController extends Controller
{
    use CrudDashboardController{
        __construct as CrudConstruct;
    }

    public function __construct()
    {
        $this->CrudConstruct();

        $this->setViewPath("apps::dashboard.device-checks");
    }
}
