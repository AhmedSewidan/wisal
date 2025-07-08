<?php

use Illuminate\Support\Facades\Route;

Route::name('dashboard.')->group( function () {

    Route::get('pages/datatable'	,'PageController@datatable')
        ->name('pages.datatable');

    Route::get('pages/deletes'	,'PageController@deletes')
        ->name('pages.deletes');
        
    Route::get('pages/manage-content/{id}'	,'PageController@manageContent')
    ->name('pages.manage.content');

    Route::get('pages/{id}/add-section/show'	,'PageController@addSectionView')
        ->name('pages.add.section.view');

    Route::get('pages/{id}/add-section/{section}'	,'PageController@addSection')
        ->name('pages.add.section');

    Route::get('pages/{id}/add-section/{section}/child'	,'PageController@addChildSection')
        ->name('pages.add.child.section');

    Route::resource('pages','PageController')->names('pages');
});
