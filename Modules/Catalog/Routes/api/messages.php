<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'messages'], function () {
    Route::post('store', 'MessageController@store');
    Route::get('public-messages', 'MessageController@getPublicMessages');
    Route::get('my-messages', 'MessageController@getMyMessages');
});