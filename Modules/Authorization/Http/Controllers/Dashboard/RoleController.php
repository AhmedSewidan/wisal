<?php

namespace Modules\Authorization\Http\Controllers\Dashboard;

use Illuminate\Routing\Controller;
use Modules\Authorization\Repositories\Dashboard\PermissionRepository;
use Modules\Core\Traits\Dashboard\CrudDashboardController;

class RoleController extends Controller
{
    use CrudDashboardController{
        CrudDashboardController::__construct as private CrudConstruct;
    }

    private $permission;

    public function __construct()
    {
        $this->CrudConstruct();
        $this->permission = new PermissionRepository;
    }


    public function index()
    {
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
        $model = $this->model;
        return $this->view('index',compact('model'));
    }
    public function create()
    {
        abort(404);
    }

    public function edit($id)
    {
        $role = $this->repository->findById($id);
        $permissions = $this->permission->getAll('category');
        return $this->view('edit' , compact('permissions','role'));
    }

}
