<?php

//use Vsch\TranslationManager\Translator;

// Route::group(['prefix' => '/' , 'middleware' => [ 'dashboard.auth','check.permission']], function() {

use Illuminate\Support\Facades\Route;

  Route::get('/' , 'DashboardController@index')->name('dashboard.home');

//  Route::group(['prefix' => 'translations'], function () {
//      Translator::routes();
//  });

  Route::get('logs', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@index');

// });



Route::name('dashboard.')->group( function () {

    Route::get('styleattrs/datatable'	,'StyleAttrController@datatable')
        ->name('styleattrs.datatable');

    Route::get('styleattrs/deletes'	,'StyleAttrController@deletes')
        ->name('styleattrs.deletes');

    Route::resource('styleattrs','StyleAttrController')->names('styleattrs');
});


Route::name('dashboard.')->group( function () {
    Route::resource('customsectionvalues','CustomSectionValueController')
    ->only(['edit','update','index'])->names('customsectionvalues');
});


Route::name('dashboard.')->group( function () {

  Route::get('customsections/datatable'	,'CustomSectionController@datatable')
      ->name('customsections.datatable');

  Route::get('customsections/showSectionByName/{name}'	,'CustomSectionController@showSectionByName')
      ->name('customsections.showSectionByName');

  Route::get('customsections/deletes'	,'CustomSectionController@deletes')
      ->name('customsections.deletes');

  Route::resource('customsections','CustomSectionController')->names('customsections');
});


Route::group(['prefix' => 'mobile-versions'], function () {

    Route::get('/' ,'MobileVersionController@index')
        ->name('dashboard.mobile-versions.index');
  
    Route::get('datatable'	,'MobileVersionController@datatable')
        ->name('dashboard.mobile-versions.datatable');
  
    Route::get('create'		,'MobileVersionController@create')
        ->name('dashboard.mobile-versions.create');
  
    Route::post('/'			,'MobileVersionController@store')
        ->name('dashboard.mobile-versions.store');
  
    Route::get('{id}/edit'	,'MobileVersionController@edit')
        ->name('dashboard.mobile-versions.edit');
  
    Route::put('{id}'		,'MobileVersionController@update')
        ->name('dashboard.mobile-versions.update');
  
    Route::delete('{id}'	,'MobileVersionController@destroy')
        ->name('dashboard.mobile-versions.destroy');
  
    Route::get('deletes'	,'MobileVersionController@deletes')
        ->name('dashboard.mobile-versions.deletes');
  
    Route::get('{id}','MobileVersionController@show')
        ->name('dashboard.mobile-versions.show');
  
  });
  