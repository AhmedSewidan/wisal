<?php

namespace Modules\User\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\User\Http\Requests\Api\TokenRequest;
use Modules\User\Repositories\Api\TokenRepository;

class TokenController extends ApiController
{
    protected $repository;

    public function __construct(TokenRepository $repository)
    {
        $this->repository = $repository;
    }

    public function store(TokenRequest $request)
    {
        try {

            if($this->repository->findByToken($request->input('token'))) {
                return $this->response([], __('Token is already exists'));
            }

            $create = $this->repository->createOrUpdate($request);

            if (!$create) {
                return $this->error(__('apps::dashboard.messages.failed'));
            }

            return $this->response([], __('apps::dashboard.messages.created'));
        } catch (\Throwable $th) {
            return $this->error($th->getMessage());
        }
    }
    
}
