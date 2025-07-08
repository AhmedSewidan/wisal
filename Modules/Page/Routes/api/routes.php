<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'pages'], function () {

    Route::get('/home', 'PageController@homePage')->name('api.pages.homepage')->middleware('cacheResponse:api-pages');
    Route::get('sections', 'PageController@pageSections')->name('api.pages.sections')->middleware('cacheResponse:api-pages');
    Route::get('{id}', 'PageController@page')->name('api.pages.show')->middleware('cacheResponse:api-pages');
});
