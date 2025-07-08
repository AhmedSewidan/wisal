<?php

namespace Modules\Authentication\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Authentication\Foundation\Authentication;
use Modules\Authentication\Http\Requests\Dashboard\LoginRequest;

class LoginController extends Controller
{
    use Authentication;

    public function __construct()
    {
        $this->guard = 'admin';
        $this->login_with = 'email';
    }

    /**
     * Display a listing of the resource.
     */
    public function showLogin()
    {
        return view('authentication::dashboard.auth.login');
    }

    /**
     * @param LoginRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function postLogin(LoginRequest $request)
    {
        $errors =  $this->login($request);

        if ($errors)
            return Response()->json([false , 'errors' => $errors],400);

        return Response()->json([true ,__('authentication::dashboard.login.message.login_success') ,'url' => route('dashboard.home')]);
    }


    /**
     * Logout method
     */
    public function logout(Request $request)
    {
        auth('admin')->logout();
        return redirect()->route('dashboard.home');
    }

}
