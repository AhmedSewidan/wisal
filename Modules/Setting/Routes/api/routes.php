<?php

Route::group(['prefix' => 'settings'], function () {

    Route::get('/{key?}'               , 'SettingController@settings')->name('api.settings.index');

});
