<?php

namespace Modules\Catalog\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Catalog\Entities\Feedback;
use Modules\Catalog\Enums\ClientRequestStatus;
use Modules\Catalog\Http\Requests\Api\FeedbackRequest;
use Modules\Catalog\Repositories\Api\FeedbackRepository;
use Modules\User\Entities\Client;
use Modules\User\Entities\User;

class FeedbackController extends ApiController
{
    protected $repository;

    public function __construct(FeedbackRepository $repository)
    {
        $this->repository = $repository;
    }

    public function submitFeedback(FeedbackRequest $request)
    {
        try {
            $client = request()->user();

            $requestRecord = $this->repository->findRequestById($request->request_id);

            if(!$requestRecord->checkClientInRequest()){
                return $this->error(__('Unauthorized to do this action'));
            }

            if (!ClientRequestStatus::canFeedback($requestRecord->status))
                return $this->error(__('Sorry, you can not give feedback for this request now'));

            if($request->feedback_on === 'client'){

                $feedbackableId = ($requestRecord->sender_id === $client->id) 
                    ? $requestRecord->receiver_id 
                    : $requestRecord->sender_id;

                $feedbackable = Client::findOrFail($feedbackableId);
            }else{
                $feedbackable = $requestRecord->user;
            }

            if(!$feedbackable)
                return $this->error(
                    __('Sorry, the person to be noticed was not found, please try again later')
                );

            $feedback = $this->repository->create($request, $feedbackable);

            if (!$feedback)
                return $this->error(__('apps::dashboard.messages.failed'));

            return $this->response();

        } catch (\Throwable $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }
}
