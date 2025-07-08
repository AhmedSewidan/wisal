<?php
use Illuminate\Support\Facades\Route;

Route::name('dashboard.')->group( function () {
    Route::resource('categories','CategoryController')->names('categories');
});
