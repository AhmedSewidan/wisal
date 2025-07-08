<?php

Route::group(['prefix' => 'transaction'], function () {

  	Route::get('/{id}' ,'TransactionController@show');
});