<?php

namespace Modules\Authorization\Repositories\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Modules\Authorization\Entities\Role;
use Modules\Core\Repositories\Dashboard\CrudRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RoleRepository extends CrudRepository
{

    public function __construct()
    {
        parent::__construct(Role::class);
    }

    public function getAllAdminsRoles($order = 'id', $sort = 'desc')
    {
        $roles = $this->model->whereHas('permissions', function($query){
                    $query->where('name','dashboard_access');
                 })->orderBy($order, $sort)->get();
        return $roles;
    }

    public function getAllCompanyOwnersRoles($order = 'id', $sort = 'desc')
    {
        $roles = $this->model->whereHas('perms', function($query){
                    $query->where('name','company_dashboard_access');
                 })->orderBy($order, $sort)->get();
        return $roles;
    }

    /**
     * Prepare Data before save or edir
     *
     * @param array $data
     * @param \Illuminate\Http\Request $request
     * @param boolean $is_create
     * @return array
     */
    public function prepareData(array $data, Request $request, $is_create = true,$model= null): array
    {
        $data['guard_name'] = 'admin';
        return $data;
    }

    public function create(Request $request)
    {
        DB::beginTransaction();

        try {

            $request->merge(['name' => $this->getUniqueName()]);
            $role = $this->model->create($request->except('permission'));

            $role->guard_name = 'admin';
            $role->save();

            $role->permissions()->attach($request->permission);

            DB::commit();
            return true;

        }catch(\Exception $e){
            DB::rollback();
            throw $e;
        }
    }

    public function update(Request $request,$id)
    {
        DB::beginTransaction();

        try {

            $role = $this->findById($id);

            
            $request->merge(['name' => $role->name]);

            $role->update($request->except('permission'));

            $role->guard_name = 'admin';
            $role->save();

            $role->permissions()->sync($request->permission);

            DB::commit();
            return true;

        }catch(\Exception $e){
            DB::rollback();
            throw $e;
        }
    }

    /**
     * @param $model
     */
    protected function deleting($model)
    {
        if(in_array($model->name,['doctor','super-admin'])){
            abort(404);
        }
    }

    private function getUniqueName()
    {
        $name = Str::random(20);

        if(Role::where('name', $name)->first()){
            return $this->getUniqueName();
        }

        return $name;
    }
    
}
