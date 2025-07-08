<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'clients'], function () {

    Route::middleware(['auth:client'])->group(function () {
        Route::middleware(['api.client-verified'])->group(function () {

            Route::middleware(['api.client-pending'])->group(function () {
                Route::post('update-gender-age', 'ProfileController@updateGenderAge');
                Route::post('update-phone', 'ProfileController@updatePhone');
                Route::post('update-bio', 'ProfileController@updateBio');
                Route::post('update-state', 'ProfileController@updateState');
                Route::post('update-job', 'ProfileController@updateJob');
                Route::post('update-profile-photo', 'ProfileController@updateProfilePhoto');
                Route::post('update-private-photos', 'ProfileController@updatePrivatePhotos');
            });
            
            Route::middleware(['api.client-active'])->group(function () {
                Route::post('update-profile-photo-auth', 'ProfileController@updateProfilePhotoAuth');
                Route::get('notifications', 'ClientController@notifications');
            });
            
        });
    });
});