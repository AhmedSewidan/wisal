<?php

namespace Modules\User\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\User\Repositories\Api\ClientRepository;
use Modules\User\Transformers\Api\NotificationResource;

class ClientController extends ApiController
{
    protected $repository;

    public function __construct(ClientRepository $repository)
    {
        $this->repository = $repository;
    }

    public function notifications()
    {
        $client = request()->user();
    
        $notifications = $client->notifications()
            ->latest()
            ->paginate(10);
            
        return $this->paginateResponse($notifications, NotificationResource::class);
    }
    
}
