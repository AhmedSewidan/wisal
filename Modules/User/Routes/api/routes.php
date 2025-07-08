<?php

use Illuminate\Support\Facades\Route;


Route::group(['prefix' => 'subscriptions'], function () {
    Route::middleware(['auth:client', 'api.client-active'])->group(function () {
        Route::get('list-subscription', 'SubscriptionController@getSubscriptions');
        Route::post('subscribe', 'SubscriptionController@requestSubscription');

        Route::post('create-pending-subscription', 'SubscriptionController@createPendingSubscription');
    });

    Route::any('payment-success/{tranId}', 'SubscriptionController@subscribeSuccess')
    ->name('api.subscription.payment.success');
    Route::any('payment-failed/{tranId}', 'SubscriptionController@subscribeFailed')
    ->name('api.subscription.payment.failed');
});


Route::group(['prefix' => 'auth'], function () {
    Route::middleware(['auth:client'])->group(function () {
        Route::post('add-token', 'TokenController@store');
    });
});
