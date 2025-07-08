<?php

use Illuminate\Support\Facades\Route;
use Modules\Catalog\Http\Controllers\Api\IgnoreController;


Route::group(['prefix' => 'requests'], function () {
    Route::any('pay-meeting-success/{tranId}', 'ClientRequestPaymentController@payMeetingSuccess')
        ->name('api.requests.pay.meeting.success');
    Route::any('pay-meeting-failed/{tranId}', 'ClientRequestPaymentController@payMeetingFailed')
        ->name('api.requests.pay.meeting.failed');
});

Route::middleware(['auth:client', 'api.client-active'])->group(function () {

    Route::group(['prefix' => 'requests'], function () {
        Route::get('/', 'ClientRequestController@requestsProfiles');
        Route::post('like-profile', 'ClientRequestController@likeProfile');
        Route::put('update/{ID}', 'ClientRequestController@update');
        Route::get('show-request/{ID}', 'ClientRequestController@requestsProfile');

        Route::post('create-pending-meeting-transaction', 'ClientRequestPaymentController@createPendingMeetingTransaction');
    });

    Route::group(['prefix' => 'packages'], function () {
        Route::get('get-packages', 'PackageController@getPackages');
    });

    Route::group(['prefix' => 'ignores'], function () {
        Route::post('ignore-client', [IgnoreController::class, 'ignoreClient']);
        Route::post('most-ignore', [IgnoreController::class, 'mostIgnoreClient']);
    });

    Route::group(['prefix' => 'feedbacks'], function () {
        Route::post('submit-feedback', 'FeedbackController@submitFeedback');
    });

    Route::group(['prefix' => 'reports'], function () {
        Route::post('submit-report', 'ReportController@submitReport');
    });
});
