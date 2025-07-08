<?php

namespace Modules\User\Http\Controllers\Dashboard;

use Illuminate\Routing\Controller;
use Modules\User\Http\Requests\Dashboard\ProfileRequest;
use Modules\User\Repositories\Dashboard\AdminRepository as Admin;
use Modules\Authorization\Repositories\Dashboard\RoleRepository as Role;

class ProfileController extends Controller
{

    function __construct(Admin $admin , Role $role)
    {
        $this->admin = $admin;
    }


    public function index()
    {
        return view('user::dashboard.profile.edit');
    }

    public function update(ProfileRequest $request)
    {
        try {
            $update = $this->admin->updateProfile($request);

            if ($update) {
              return Response()->json([true , __('apps::dashboard.messages.updated')]);
            }

            return Response()->json([true , __('apps::dashboard.messages.failed')]);
        } catch (\PDOException $e) {
            return Response()->json([false, $e->errorInfo[2]]);
        }
    }

}
