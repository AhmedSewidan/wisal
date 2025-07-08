<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'auth'], function () {

    Route::post('register', 'AuthController@register')
        ->name('api.auth.register');

    Route::post('send-otp', 'AuthController@sendOtp')
        ->name('api.auth.send-otp');
    
    Route::post('verify-acount', 'AuthController@verifyAcount')
        ->name('api.auth.verify-acount');

    Route::post('login', 'AuthController@login')
        ->name('api.auth.login');

    Route::post('reset-password-out-auth', 'AuthController@resetPasswordOutAuth');

    Route::middleware(['auth:client'])->group(function(){
        Route::get('logout', 'AuthController@logout')
            ->name('api.auth.logout');

        Route::get('delete-account', 'AuthController@deleteAccount');

        Route::middleware(['api.client-active'])->group(function(){
            Route::post('reset-password-in-auth', 'AuthController@resetPasswordInAuth');

        });
    });
});
