<?php

namespace Modules\Catalog\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Core\Traits\Dashboard\CrudDashboardController;

class BlockedIpController extends Controller
{
    use CrudDashboardController;

    public function toggleBlockIp($IPAddress)
    {
        try {
            $create = $this->repository->toggleBlockIp($IPAddress);

            if ($create) {
                return $this->createdResponse($create , [true , __('The process was successful')]);
            }

            return $this->createError($create , [false  , __('apps::dashboard.messages.failed')]);
        } catch (\PDOException $e) {

            return $this->createError(null , [false, $e->errorInfo[2]]);
        }
    }
}
