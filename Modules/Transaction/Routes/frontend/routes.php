<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'payment'], function () {

       Route::any('response','TransactionController@paymentResponse')->name('frontend.payment.response');
       Route::get('invoice/{id}','TransactionController@invoiceView')->name('frontend.payment.invoice');
       Route::get('sendmail-and-delete-sh/{id}','TransactionController@sendmailAndDeleteSh')->name('frontend.sendmail.deletesh');
});