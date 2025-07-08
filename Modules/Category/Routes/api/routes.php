<?php

use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'categories'], function () {
    Route::get('/', 'CategoryController@index');
    Route::middleware(['auth:client', 'api.client-pending'])->group(function(){
        Route::post('answer-questions', 'CategoryController@answerQuestions');
    });
});