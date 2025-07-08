<?php

namespace Modules\Catalog\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Catalog\Http\Requests\Api\IgnoreRequest;
use Modules\Catalog\Http\Requests\Api\UnIgnoreRequest;
use Modules\Catalog\Repositories\Api\IgnoreRepository;

class IgnoreController extends ApiController
{
    protected $repository;

    public function __construct(IgnoreRepository $repository)
    {
        $this->repository = $repository;
    }

    public function ignoreClient(IgnoreRequest $request)
    {
        try {
            $ignored = $this->repository->create($request);


            if (!$ignored['status'] && $ignored['subscription'] == false) {
                return $this->errorResponse(
                    $ignored['message'],
                    [
                        'subscription' => $ignored['subscription']
                    ],
                    200
                );
            }elseif(!$ignored['status']){
                return $this->errorResponse(
                    $ignored['message'],
                    [
                        'subscription' => $ignored['subscription']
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

    public function mostIgnoreClient(UnIgnoreRequest $request)
    {
        try {
            $ignored = $this->repository->mostIgnoreClient($request);

            if (!$ignored)
                return $this->error(__('apps::dashboard.messages.failed'));

            return $this->response();
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        } catch (\Throwable $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }
}
