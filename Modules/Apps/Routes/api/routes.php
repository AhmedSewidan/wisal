<?php

Route::post('/contactus', 'HomeController@contactus')->name('api.contactus');

Route::group(['prefix' => 'mobile-versions'], function () {
    Route::get('/get-versions', 'MobileVersionController@getVersions');
});