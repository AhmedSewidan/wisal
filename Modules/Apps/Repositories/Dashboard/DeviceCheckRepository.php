<?php

namespace Modules\Apps\Repositories\Dashboard;

use Modules\Apps\Entities\DeviceCheck;
use Modules\Core\Repositories\Dashboard\CrudRepository;
use Modules\Core\Traits\Api\Cache\Cache;

class DeviceCheckRepository extends CrudRepository
{
    public function __construct()
    {
        parent::__construct(new DeviceCheck());
    }

    public function modelCreated($model, $request, $is_created = true): void
    {
        Cache::flush('device_checks');
        parent::modelCreated($model, $request, $is_created);
    }

    public function modelUpdated($model, $request): void
    {
        Cache::flush('device_checks');
        parent::modelUpdated($model, $request);
    }

    /**
     * Model commited call back function
     *
     * @param mixed $model
     * @param \Illuminate\Http\Request $request
     * @param string $event_type is created flag
     * @return void
     */
    public function commitedAction($model, $request, $event_type = "create"): void
    {
        switch($event_type){
            case "delete":
                Cache::flush('device_checks');
                break;
        }
    }

}
