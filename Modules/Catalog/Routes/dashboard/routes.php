<?php

use Illuminate\Support\Facades\Route;

Route::name('dashboard.')->group(function () {

    Route::get('packages/datatable', 'PackageController@datatable')
        ->name('packages.datatable');

    Route::get('packages/deletes', 'PackageController@deletes')
        ->name('packages.deletes');

    Route::resource('packages', 'PackageController')->names('packages');

    Route::get('messages/datatable', 'MessageController@datatable')
        ->name('messages.datatable');

    Route::get('messages/deletes', 'MessageController@deletes')
        ->name('messages.deletes');

    Route::resource('messages', 'MessageController')->names('messages');

    Route::get('reports/datatable', 'ReportController@datatable')
        ->name('reports.datatable');

    Route::get('reports/deletes', 'ReportController@deletes')
        ->name('reports.deletes');

    Route::get('reports/read/{id}', 'ReportController@makeAsRead')->name('reports.read');

    Route::resource('reports', 'ReportController')->names('reports');

    // client requests
    Route::get('clientrequests/datatable', 'ClientRequestController@datatable')
        ->name('clientrequests.datatable');

    Route::get('clientrequests/deletes', 'ClientRequestController@deletes')
        ->name('clientrequests.deletes');

    Route::get('clientrequests/active', 'ClientRequestController@index')
        ->name('clientrequests.active');

    Route::get('clientrequests/rejected', 'ClientRequestController@index')
        ->name('clientrequests.rejected');

    Route::get('clientrequests/completed', 'ClientRequestController@index')
        ->name('clientrequests.completed');

    Route::resource('clientrequests', 'ClientRequestController')->names('clientrequests');

    // client requests
    Route::get('request-payments/pending', 'ClientRequestPaymentController@index')
        ->name('request-payments.pending');

    // feedbacks
    Route::get('clientrequests/feedbacks/datatable', 'FeedbackController@requestsDatatable')
        ->name('clientrequests.feedbacks.datatable');

    Route::resource('feedbacks', 'FeedbackController')
        ->names('feedbacks')
        ->only('destroy');

    Route::get('block-ips/block/{ip}', 'BlockedIpController@toggleBlockIp')
        ->name('block-ips.block');

    // client request payments
    Route::get('request-payments/accept/{paymentId}/{transactionId}', 'ClientRequestPaymentController@acceptPayment')
        ->name('request-payments.accept');

    Route::get('request-payments/reject/{paymentId}/{transactionId}', 'ClientRequestPaymentController@rejectPayment')
        ->name('request-payments.reject');

    Route::get('request-payments/transactions/pending', 'ClientRequestPaymentController@index')
        ->name('request-payments.transactions.pending');
});
