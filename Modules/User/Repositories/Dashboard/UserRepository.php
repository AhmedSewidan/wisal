<?php

namespace Modules\User\Repositories\Dashboard;

use Modules\Core\Repositories\Dashboard\CrudRepository;
use Modules\User\Entities\Admin;
use Modules\User\Entities\User;
use Hash;
use Illuminate\Http\Request;
use DB;

class UserRepository extends CrudRepository
{

  /**
     * Prepare Data before save or edir
     *
     * @param array $data
     * @param \Illuminate\Http\Request $request
     * @param boolean $is_create
     * @param object $model
     * @return array
     */
    public function prepareData(array $data, Request $request, $is_create = true,$model = null): array
    {
        $data["password"] = $request->password ?  Hash::make($request->password) : $model->password;

        return $data;
    }

    /**
     * Model created call back function
     *
     * @param mixed $model
     * @param \Illuminate\Http\Request $request is Request
     * @return void
     */
    public function modelCreated($model, $request, $is_created = true): void
    {

        if($request['roles'] != null)
            $this->saveRoles($model,$request);
    }

    /**
     * Model update call back function
     *
     * @param mixed $model
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function modelUpdated($model, $request): void
    {
        if($request['roles'] != null){
            
            $user = Admin::find($model->id);
            $model->syncRoles($request['roles']);
        }
    }

    public function saveRoles($user,$request)
    {
        $user = Admin::find($user->id);
        $user->assignRole($request['roles']);
        return true;
    }
}
