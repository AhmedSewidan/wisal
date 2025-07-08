<?php

namespace Modules\User\Http\Controllers\Dashboard;

use App;
use Illuminate\Support\Facades\DB;
use Modules\Core\Traits\NotificationHelper;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Modules\Core\Traits\Dashboard\CrudDashboardController;
use Modules\User\Http\Requests\Dashboard\ClientNotificationRequest;
use Modules\User\Repositories\Dashboard\ProfileRepository;

class ClientController extends Controller
{
    use CrudDashboardController;

    public function notificationView()
    {
        return $this->view('notification');
    }

    public function sendNotification(ClientNotificationRequest $request)
    {
        $ids = $request->clients && count((array)$request->clients) ? (array)$request->clients : null;

        NotificationHelper::sendNotification($ids, $request->title,$request->body);
        return Response()->json([true, __('Message sent successfully')]);
    }

    public function index()
    {
        $model = $this->model;
        return $this->view('index',compact('model'));
    }

    public function toggleBlockClient($id)
    {
        try {
            $model = $this->repository->toggleBlock($id);

            $model->tokens()->delete();
            
            $message = $model->block_status ? __('Client blocked successfully') 
                : __('Block has been brocken successfully');

            if ($model) {
                return $this->responseJson([true , $message]);
            }

            return $this->responseJson([false  , __('apps::dashboard.messages.failed')]);
        } catch (\Exception $e) {
            return $this->responseJson([false, $e->getMessage()]);
        }
    }

    public function store(ProfileRepository $profileRepo)
    {
        $request = App::make($this->request);

        DB::beginTransaction();
        try {
            $client = $this->repository->create($request);

            $request['client_id'] = $client->id;
            $profile = $profileRepo->create($request);

            if (!$client || !$profile) {
                return $this->createError($client , [false  , __('apps::dashboard.messages.failed')]);;
            }

            DB::commit();
            return $this->createdResponse($client , [true , __('apps::dashboard.messages.created')]);
        } catch (\PDOException $e) {
            DB::rollback();
            return $this->createError(null , [false, $e->errorInfo[2]]);
        }
    }

    public function update(Request $request, $id, ProfileRepository $profileRepo)
    {
        $request = App::make($this->request);
        
        DB::beginTransaction();
        try {
            $updatedClient = $this->repository->update($request,$id);

            $request->request->remove('trash_restore');
            $profileId = $updatedClient?->profile?->id;
            $updatedProfile = $profileRepo->update($request,$profileId);

            if (!$updatedClient || !$updatedProfile) {
                return $this->updateError(null , [false  , __('apps::dashboard.messages.failed')]);
            }

            DB::commit();
            return $this->updatedResponse(null , [true , __('apps::dashboard.messages.updated')]);
        } catch (\PDOException $e) {

            DB::rollback();
            return $this->updateError(null , [false, $e->errorInfo[2]]);
        }
    }
}
