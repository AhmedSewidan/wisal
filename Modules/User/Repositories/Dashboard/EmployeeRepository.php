<?php

namespace Modules\User\Repositories\Dashboard;

use Modules\Core\Repositories\Dashboard\CrudRepository;
use Hash;
use Modules\User\Entities\Admin;
use Illuminate\Http\Request;

class EmployeeRepository extends CrudRepository
{

    public function getModel()
    {
        return $this->model->EmployeeCheck();
    }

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

        if(!$request->password) {
            unset($data["password"]);
        }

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
        if ($request['roles'] != null)
            $this->saveRoles($model, $request);
        $model->branches()->sync($request->branches);
        $model->branch_employee = true;
        $model->password = Hash::make($request->password);
        $model->save();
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
        if ($request['roles'] != null) {
            $this->syncRoles($model, $request);
        }

        if($request->password) {

            $model->password = Hash::make($request->password);
            $model->save();
        }
        $model->branches()->sync($request->branches);
    }

    public function saveRoles($user, $request)
    {
        $user->refresh();
        $user = Admin::find($user->id);
        $user->assignRole($request['roles']);
        return true;
    }

    public function syncRoles($user, $request)
    {
        $user->refresh();
        $user = Admin::find($user->id);
        $user->syncRoles($request['roles']);
        return true;
    }
}
