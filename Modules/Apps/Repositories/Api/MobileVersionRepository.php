<?php

namespace Modules\Apps\Repositories\Api;

use Illuminate\Http\Request;
use Modules\Apps\Entities\MobileVersion;
use Modules\Core\Repositories\Dashboard\CrudRepository;

class MobileVersionRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(new MobileVersion());
    }

    /**
     * Find the last iOS version.
     *
     * @return MobileVersion|null
     */
    public function findLastAndroidVersion()
    {
        return $this->model
            ->where('system', 'android')
            ->where('last_version', 1)
            ->first();
    }

    public function findLastIOSVersion()
    {
        return $this->model
            ->where('system', 'ios')
            ->where('last_version', 1)
            ->first();
    }

    public function findCurrentOSVersion(Request $request)
    {
        return $this->model
            ->where('version', $request->current_version)
            ->where('system', $request->os)
            ->first();
    }
}
