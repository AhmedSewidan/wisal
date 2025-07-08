<?php

namespace Modules\Apps\Http\Controllers\Dashboard;

use Illuminate\Routing\Controller;
use Modules\Apps\Entities\MobileVersion;
use Modules\Apps\Http\Requests\Dashboard\AppHomeRequest;
use Modules\Apps\Http\Requests\Dashboard\MobileVersionRequest;
use Modules\Core\Traits\Dashboard\CrudDashboardController;

class MobileVersionController extends Controller
{
    use CrudDashboardController{
        __construct as CrudConstruct;
    }

    public function __construct()
    {
        $this->CrudConstruct();
        $this->setModel(MobileVersion::class);
        $this->setRequest(MobileVersionRequest::class);

        $this->setViewPath("apps::dashboard.mobile-versions");
    }
}
