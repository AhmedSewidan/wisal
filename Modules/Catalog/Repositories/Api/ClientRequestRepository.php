<?php

namespace Modules\Catalog\Repositories\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Modules\Catalog\Entities\ClientRequest;
use Modules\Catalog\Enums\ClientRequestStatus;
use Modules\Core\Traits\NotificationHelper;

class ClientRequestRepository
{
    protected $request;
    protected $ignoreRepo;

    function __construct(ClientRequest $request, IgnoreRepository $ignoreRepo)
    {
        $this->ignoreRepo = $ignoreRepo;
        $this->request = $request;
    }

    public function requests(Request $request)
    {
        try {
            $client = request()->user();
            $type = $request->type;
            $statusClass = ClientRequestStatus::class;

            $like       = $statusClass::LIKE->value;
            $completed  = $statusClass::COMPLETED->value;
            $rejected   = $statusClass::REJECTED->value;
            $paid       = $statusClass::REQUEST_PAID->value;
            // pending, active, rejected, completed

            $query = $this->request->query()
                ->where(function ($q) use ($client) {
                    $q->where('sender_id', $client->id)
                    ->orWhere('receiver_id', $client->id);
                });

            switch ($type) {
                case 'pending':
                    $result = $query->where('status', $like)
                                    ->where('receiver_id', $client->id)
                                    ->select('*') 
                                    ->selectRaw("sender_id as target_id")
                                    ->get();
                    break;
            
                case 'rejected':
                    $result = $query->where('status', $rejected)
                                    ->select('*') 
                                    ->selectRaw("
                                        CASE 
                                            WHEN sender_id = ? THEN receiver_id 
                                            ELSE sender_id 
                                        END as target_id
                                    ", [$client->id])
                                    ->get();
                    break;
            
                case 'completed':
                    $result = $query->where('status', $completed)
                                    ->select('*') 
                                    ->selectRaw("
                                        CASE 
                                            WHEN sender_id = ? THEN receiver_id 
                                            ELSE sender_id 
                                        END as target_id
                                    ", [$client->id])
                                    ->get();
                    break;
            
                case 'active':
                    $result = $query->whereNotIn('status', [$like, $completed, $rejected])
                                    ->select('*') 
                                    ->selectRaw("
                                        CASE 
                                            WHEN sender_id = ? THEN receiver_id 
                                            ELSE sender_id 
                                        END as target_id
                                    ", [$client->id])
                                    ->get();
                    break;
            
                default:
                    return collect([]);
            }
            
            return $result;

        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function create(Request $request)
    {
        DB::beginTransaction();

        try {
            $client = request()->user()->load(['profile']);
            $receiver_id = $request['receiver_id'];
            

            $clientRequest = $this->request->create([
                'sender_id' => $client->id,
                'receiver_id' => $receiver_id,
                'status' => ClientRequestStatus::LIKE->value
            ]);

            $submitLikeResult = $client->submitLike();
            if (!$submitLikeResult['status']) {
                return $submitLikeResult;
            }

            $this->ignoreRepo->checkAndCompletelyIgnore($receiver_id);

            DB::commit();
            $this->commitAction($clientRequest);
            return ['status' => true];
        } catch (\Throwable $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function update( Request $request, $id )
    {
        DB::beginTransaction();

        try {
            $clientRequest = $this->findById($id);
            
            $statusClass = ClientRequestStatus::class;
            
            $targetStatus = $statusClass::titleToIndex( $request->status );

            $clientRequest->update([
                'status' => $targetStatus->value
            ]);

            DB::commit();
            $this->commitAction($clientRequest, 'update');
            

            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function commitAction($clientRequest, $event_type = 'create')
    {
        $client = request()->user();
        $notificableId = $clientRequest->sender_id == $client->id 
            ? $clientRequest->receiver_id : $clientRequest->sender_id;

        $title = ClientRequestStatus::notificationTitle($clientRequest->status, $client->name);
        $body = ClientRequestStatus::notificationBody($clientRequest->status, $client->name);

        if($title && $body){
            NotificationHelper::sendNotification(
                $notificableId,
                $title,
                $body,
            );
        }
    }

    public function findById($id)
    {
        return $this->request->find($id);
    }

    public function findByReceiverId($receiverId)
    {
        $client = request()->user();
        return $this->request
            ->where(function ($q) use ($client, $receiverId) {
                $q->where('sender_id', $client->id)
                    ->where('receiver_id', $receiverId);
            })
            ->orWhere(function ($q) use ($client, $receiverId) {
                $q->where('sender_id', $receiverId)
                    ->where('receiver_id', $client->id);
            })
            ->first();
    }

}
