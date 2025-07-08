<?php

namespace Modules\Setting\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Core\Traits\Api\Cache\Cache;
use Modules\Core\Traits\Dashboard\CrudDashboardController;
use Modules\Setting\Repositories\Dashboard\SettingRepository as Setting;

class SettingController extends Controller
{
    use CrudDashboardController;

    function __construct(Setting $setting)
    {
        $this->setting = $setting;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('setting::dashboard.index');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     */
    public function update(Request $request)
    {
        try {
            $this->setting->set($request);
            Cache::flush('settings');
            return $this->updatedResponse(null , [true , __('apps::dashboard.messages.updated')]);
        } catch (\Throwable $th) {
            return $this->updateError(null , [false  , $th->getMessage()]);
            return $this->updateError(null , [false  , __('apps::dashboard.messages.failed')]);
        }
    }

}
