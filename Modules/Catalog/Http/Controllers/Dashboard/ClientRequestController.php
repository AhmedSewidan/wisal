<?php

namespace Modules\Catalog\Http\Controllers\Dashboard;

use App;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Catalog\Enums\ClientRequestStatus;
use Modules\Core\Traits\Dashboard\CrudDashboardController;

class ClientRequestController extends Controller
{
    use CrudDashboardController;

    public function update(Request $request, $id)
    {
        $request = App::make($this->request);

        try {
            // $record = $this->repository->findById($id);

            // $canUpdate = ClientRequestStatus::canUpdateMeeting($record->status);

            // if(! $canUpdate) {
            //     return $this->updateError(null , [
            //         false, __("You can't update this request now !")
            //     ]);
            // }

            $update = $this->repository->update($request, $id);

            if ($update) {
                return $this->updatedResponse($update , [true , __('apps::dashboard.messages.updated')]);
            }

            return $this->updateError($update , [false  , __('apps::dashboard.messages.failed')]);
        } catch (\PDOException $e) {

            return $this->updateError(null , [false, $e->errorInfo[2]]);
        }
    }
}
