<?php

namespace Modules\Apps\Http\Controllers\Api;

use Illuminate\Http\Request;
use Modules\Apps\Repositories\Api\MobileVersionRepository;
use Modules\Apps\Transformers\Api\VersionsResource;

class MobileVersionController extends ApiController
{
    protected $repository;

    public function __construct(MobileVersionRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getVersions(Request $request)
    {
        $android = $this->repository->findLastAndroidVersion();
        $ios = $this->repository->findLastIosVersion();
        $currentOS = $this->repository->findCurrentOSVersion($request);

        $data = [
            'last_version_android' => $android ? $android->version : null,
            'last_version_ios' => $ios ? $ios->version : null,
            'last_version_android_status' => $android ? 
                ($android->production_status ? 'live' : 'test') : null,

            'last_version_ios_status' => $ios ? 
                ($ios->production_status ? 'live' : 'test') : null,

            'current_version_status' => $currentOS ? 
                ($currentOS->production_status ? 'live' : 'test') : null,
        ];

        return $this->response($data);
    }
}
