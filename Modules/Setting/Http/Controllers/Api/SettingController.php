<?php

namespace Modules\Setting\Http\Controllers\Api;

use Modules\Setting\Transformers\Api\SettingResource;
use Setting;
use Illuminate\Http\Request;
use Modules\Apps\Http\Controllers\Api\ApiController;

class SettingController extends ApiController
{
    public function settings($key = null)
    {
        if($key){

            $settings =  Setting::get($key);
        }else{

            $settings =  new SettingResource([]);
        }
        return $this->response($settings);
    }

}
