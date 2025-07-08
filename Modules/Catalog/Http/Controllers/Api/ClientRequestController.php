<?php

namespace Modules\Catalog\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Catalog\Enums\ClientRequestStatus;
use Modules\Catalog\Http\Requests\Api\ClientRequestRequest;
use Modules\Catalog\Repositories\Api\ClientRequestRepository;
use Modules\Catalog\Repositories\Api\IgnoreRepository;
use Modules\User\Entities\Profile;
use Modules\Catalog\Transformers\Api\RequestProfileResource;

class ClientRequestController extends ApiController
{
    protected $repository;

    public function __construct(ClientRequestRepository $repository)
    {
        $this->repository = $repository;
    }

    public function requestsProfiles(Request $request)
    {
        try {
            $result = $this->repository->requests($request);

            $targetIds = $result->pluck('target_id')->toArray();
            $profiles = Profile::with(['client', 'state', 'country'])
                ->whereIn('client_id', $targetIds)
                ->get()
                ->keyBy('client_id');

            $authClient = request()->user()->load(['profile']); 

            $data = $result->map(function ($clientRequest) use ($profiles, $authClient): object {
                $preparedData = $clientRequest->prepareRequestData($authClient);

                return (object) [
                    'profile' => $profiles->get($clientRequest->target_id),
                    'request' => $preparedData
                ];
            })->values();


            return $this->response([
                'profiles' => RequestProfileResource::collection($data)
            ]);

        } catch (\Throwable $th) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function requestsProfile($requestId)
    {
        try {
            $clientRequest = $this->repository->findById($requestId);

            if(!$clientRequest){
                return $this->error(__("Request doesn't exists"));
            }

            if (!$clientRequest->checkClientInRequest()) {      // importent for logic after that
                return $this->error(__('Unauthorized to access this request'));
            }
            
            $authClient = request()->user();
            $otherClientId = $clientRequest->sender_id === $authClient->id 
                ? $clientRequest->receiver_id 
                : $clientRequest->sender_id;

            $profile = Profile::with(['client', 'state', 'country'])
                ->where('client_id', $otherClientId)
                ->first();

            $preparedData = $clientRequest->prepareRequestData($authClient);

            $data = (object) [
                'profile' => $profile,
                'request' => $preparedData
            ];


            return $this->response([
                'profile' => new RequestProfileResource($data)
            ]);

        } catch (\Throwable $th) {
            return $this->error($th->getMessage());
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function likeProfile(ClientRequestRequest $request)
    {
        try {
            $client = request()->user();
            $receiver_id = $request['receiver_id'];

            if ($client->id == $receiver_id) {
                return $this->error(__("You can't send like to yourself"));
            }

            $oldRequest = $this->repository->findByReceiverId($receiver_id);
            if ($oldRequest) {
                return $this->error(__('A request to this user was sent in advance'));
            }

            $request = $this->repository->create($request);

            if (!$request['status'] && $request['subscription'] == false) {
                return $this->errorResponse(
                    $request['message'],
                    [
                        'subscription' => $request['subscription']
                    ],
                    200
                );
            }elseif(!$request['status']){
                return $this->errorResponse(
                    $request['message'],
                    [
                        'subscription' => $request['subscription']
                    ]
                );
            }

            return $this->response();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        } catch (\Throwable $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function update(ClientRequestRequest $request, $id, ClientRequestPaymentController $requestPaymentController)
    {
        try {
            $clientRequest = $this->repository->findById($id);
            $client = request()->user();

            if (!$clientRequest) {
                return $this->error(__('Request not found'));
            }

            if (!$clientRequest->checkClientInRequest()) {
                return $this->error(__('Unauthorized to do this action'));
            }
            
            if ( !$client->profile->without_subscription && !$client->hasSubscriptionNotFree()) { // if not Egyptian girl
                return $this->error(__("You can't do this action please renew subscription"));
            }

            $currentStatus = $clientRequest->status;
            $statusClass = ClientRequestStatus::class;
            $targetStatus = $statusClass::titleToIndex($request->status);

            if ($targetStatus->value == $statusClass::REJECTED->value) {
                $update = $this->repository->update($request, $id);
                return $this->response();
            }

            $upcomingStatus = $statusClass::upcomingStatus($clientRequest->status);

            if (!$upcomingStatus || !$targetStatus || $upcomingStatus->value !== $targetStatus->value) {
                return $this->error(__('Invalid status'));
            }

            $isSender = $clientRequest->sender_id == $client->id;

            $canPerformAction = $isSender
                ? $statusClass::canSenderDoUpcomingAction($currentStatus)
                : $statusClass::canReceiverDoUpcomingAction($currentStatus);

            if($upcomingStatus == $statusClass::ASK_FOR_PHOTOS_ACCESS){
                $canPerformAction = $client->profile->gender == 'male' ? true : false;
            } elseif ($upcomingStatus == $statusClass::ACCEPTED_PHOTOS_ACCESS){
                $canPerformAction = $client->profile->gender == 'male' ? false : true;
            }

            if (!$canPerformAction) {
                return $this->error(__('You are not allowed to perform this action'));
            }

            if ($upcomingStatus->value == $statusClass::REQUEST_PAID->value) {
                return $requestPaymentController->createPaymentMeetingUrl($id);
            }
            $update = $this->repository->update($request, $id);

            if (!$update)
                return $this->error(__('apps::dashboard.messages.failed'));

            return $this->response();
        } catch (\Throwable $e) {
            return $this->error($e->getMessage());
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }
}
