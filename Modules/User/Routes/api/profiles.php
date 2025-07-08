<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'profiles'], function () {
    Route::middleware(['auth:client'])->group(function () {
        Route::middleware(['api.client-active'])->group(function () {
            Route::get('private-photos', 'ProfileController@privatePhotos');
            Route::post('update-profile', 'ProfileController@updateProfile');
            Route::get('show-profile', 'ProfileController@showProfile');        // show auth profile

            Route::post('add-photo', 'ProfileController@addPhoto');
            Route::delete('delete-photo/{photoId}', 'ProfileController@deletePhoto');
    
            Route::get('show-profiles', 'ProfileController@showProfiles');      // show all profiles
            Route::get('ignored-profiles', 'ProfileController@ignoredProfiles');      // show profiles i ignored
        });
    });
});
