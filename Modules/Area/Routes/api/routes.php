<?php


use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'area','as' => 'api.area.'], function () {

       Route::get('countries', 'AreaController@countries')->name('countries');
       Route::get('states/{countryId}', 'AreaController@states')->name('states');
});