<?php

namespace Modules\Catalog\Http\Controllers\Api;

use DB;
use Illuminate\Http\Request;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Catalog\Entities\Message;
use Modules\Catalog\Http\Requests\Api\MessageRequest;
use Modules\Catalog\Repositories\Api\MessageRepository;
use Modules\Catalog\Repositories\Dashboard\BlockedIpRepository;
use Modules\Catalog\Transformers\Api\MessageResource;

class MessageController extends ApiController
{
    protected $repository;

    public function __construct(MessageRepository $repository)
    {
        $this->repository = $repository;
    }

    public function store(MessageRequest $request, BlockedIpRepository $blockedIpRepo)
    {
        DB::beginTransaction();
        try {

            $is_blocked = $blockedIpRepo->findByIP($request->ip());
            
            if ($is_blocked) 
                return $this->error(__("You have been blocked. You can't send any messages!"));

            $message = $this->repository->create($request);

            if (!$message)
                return $this->error(__('apps::dashboard.messages.failed'));

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $message->addMedia($photo)->toMediaCollection('messages_photos');
                }
            }

            DB::commit();
            return $this->response([], __('Message sent successfully'));
        } catch (\PDOException $e) {
            DB::rollback();
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function getMyMessages( Request $request)
    {
        try {
            $query = $this->repository->myMessagesQuery( $request);
    
            $data = $query->paginate(10);
    
            return $this->paginateResponse($data,MessageResource::class);
        } catch (\Throwable $e) {
            return Message::where('id', 0)->paginate();
        }
    }

    public function getPublicMessages( Request $request)
    {
        $query = $this->repository->publicMessagesQuery( $request);

        $data = $query->paginate(10);

        return $this->paginateResponse($data,MessageResource::class);
    }
}
