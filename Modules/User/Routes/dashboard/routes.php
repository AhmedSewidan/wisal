<?php

use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'users'], function () {

	Route::get('/', 'UserController@index')
		->name('dashboard.users.index');

	Route::get('datatable', 'UserController@datatable')
		->name('dashboard.users.datatable');

	Route::get('create', 'UserController@create')
		->name('dashboard.users.create');

	Route::post('/', 'UserController@store')
		->name('dashboard.users.store');

	Route::get('{id}/edit', 'UserController@edit')
		->name('dashboard.users.edit');

	Route::put('{id}', 'UserController@update')
		->name('dashboard.users.update');

	Route::delete('{id}', 'UserController@destroy')
		->name('dashboard.users.destroy');

	Route::get('deletes', 'UserController@deletes')
		->name('dashboard.users.deletes');

	Route::get('{id}', 'UserController@show')
		->name('dashboard.users.show');
});

Route::group(['prefix' => 'profile'], function () {

	Route::get('/', 'ProfileController@index')
		->name('dashboard.profile.edit');

	Route::put('update', 'ProfileController@update')
		->name('dashboard.profile.update');
});


Route::name('dashboard.')->group(function () {

	Route::get('clients/datatable', 'ClientController@datatable')
		->name('clients.datatable');

	Route::get('clients/deletes', 'ClientController@deletes')
		->name('clients.deletes');

	Route::get('clients/send-notification', 'ClientController@notificationView')
		->name('clients.notification.view');

	Route::post('clients/send-notification', 'ClientController@sendNotification')
		->name('clients.notification.send');

	Route::get('clients/switch/{id}/{action}', 'ClientController@switcher')->name('clients.switch');

	Route::get('clients/clients-dashboard', 'ClientController@clientsDashboard')
		->name('client.dashboard');

	Route::get('clients/{id}', 'ClientController@toggleBlockClient')
		->name('clients.toggle-block');

	Route::resource('clients', 'ClientController')->names('clients');
});

Route::name('dashboard.')->group(function () {

	Route::get('package/subscriptions/datatable', 'SubscriptionController@packadgesDatatable')
		->name('package.subscriptions.datatable');

	Route::get('subscriptions/accept/{subscriptionId}/{transactionId}', 'SubscriptionController@acceptSubscription')
		->name('subscriptions.accept');

	Route::get('subscriptions/reject/{subscriptionId}/{transactionId}', 'SubscriptionController@rejectSubscription')
		->name('subscriptions.reject');

	Route::get('subscriptions/transactions/pending', 'SubscriptionController@index')
		->name('subscriptions.transactions.pending');

	Route::resource('subscriptions', 'SubscriptionController')
		->only(['destroy'])
		->names('subscriptions');

	Route::get('subscriptions/cancel/{id}', 'SubscriptionController@cancelSubscription')
		->name('subscriptions.cancel');
});
