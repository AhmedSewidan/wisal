<?php

namespace Modules\Catalog\Http\Controllers\Api;

use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Catalog\Transformers\Api\PackageResource;
use Modules\Catalog\Repositories\Api\PackageRepository;

class PackageController extends ApiController
{
    protected $repository;

    public function __construct(PackageRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getPackages()
    {
        $packages = $this->repository->query()->get();
        return $this->paginateResponse(
            $packages,
            PackageResource::class
        );
    }
}
