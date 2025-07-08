<?php
use Modules\Apps\Routes\frontend\VueRoutes;


 foreach(VueRoutes::ROUTES as $route){
     Route::get($route, "HomeController@index");
 }