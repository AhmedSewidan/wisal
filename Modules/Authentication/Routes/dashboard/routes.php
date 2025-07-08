<?php
use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'logout','middleware' => 'auth:admin'], function () {

    // Logout
    Route::get('/', 'LoginController@logout')
    ->name('dashboard.logout');
});


Route::group(['prefix' => 'login','middleware' => 'guest:admin'], function () {

//    if (env('LOGIN')):

        // Show Login Form
        Route::get('/', 'LoginController@showLogin')
        ->name('dashboard.login');

        // Submit Login
        Route::post('/', 'LoginController@postLogin')
        ->name('dashboard.login.post');

//    endif;

});
