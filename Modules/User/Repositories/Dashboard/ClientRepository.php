<?php

namespace Modules\User\Repositories\Dashboard;

use Modules\Core\Repositories\Dashboard\CrudRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Hash;

class ClientRepository extends CrudRepository
{

    public function appendFilter(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {
        $query->with([
            'profile',
            'profile.state',
            'profile.country',
        ]);
        
        return $query;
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
        $data['status'] = $request->status && $request->status == 'on' ? 1 : 0;

        if(!$is_create && $model && !$request->status )
            $model->tokens()->delete();

        $data['phone'] = str_replace(('+'.$request->phone_code),'',$request->phone);
        
        if($model)
            $data['password'] = $request->password ? Hash::make($request->password) : $model->password;

        return $data;
    }

    /**
     * Append custom filter
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function appendSearch(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {

        $query->orWhere('email', 'like', '%' . $request->input('search') . '%');
        $query->orWhere('phone', 'like', '%' . $request->input('search') . '%');
        $query->orWhere('name', 'like', '%' . $request->input('search') . '%');
        return $query;
    }

    public function toggleBlock($id)
    {
        DB::beginTransaction();
        
        try {
            $model = $this->findById($id);
            
            $model->update([
                'block_status' => $model->block_status ? 0 : 1
            ]);

            DB::commit();
            return $model;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

}
