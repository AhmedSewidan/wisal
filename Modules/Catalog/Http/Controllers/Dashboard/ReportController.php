<?php

namespace Modules\Catalog\Http\Controllers\Dashboard;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Routing\Controller;
use Modules\Core\Traits\Dashboard\CrudDashboardController;

class ReportController extends Controller
{
    use CrudDashboardController;

    public function makeAsRead($id)
    {
        try {
            $report = $this->repository->makeAsRead($id);

            if (!$report)
                return $this->updateError($report , [false  , __('apps::dashboard.messages.failed')]);

            return $this->updatedResponse($report , [true , __('Read successfully')]);
        } catch (ModelNotFoundException $e) {
            return $this->updateError(null , [false  , __('apps::dashboard.messages.failed')]);
        } catch (\PDOException $e) {
            return $this->updateError(null , [false  , __('apps::dashboard.messages.failed')]);
        }
    }
}
