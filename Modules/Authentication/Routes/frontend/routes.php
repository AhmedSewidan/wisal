<?php

Route::group(['prefix' => 'reset'], function () {

    // Show Forget Password Form
    Route::get('{token}', 'ResetPasswordController@resetPassword')
    ->name('frontend.password.reset')
    ->middleware('guest');

    // Send Forget Password Via Mail
    Route::post('/', 'ResetPasswordController@updatePassword')
    ->name('frontend.password.update');

});


Route::group(['prefix' => 'auth/activation'], function () {

    Route::get('/{id}', 'AccountActivationController@activationView')
    ->name('frontend.auth.activation');

    Route::get('/{id}/resend', 'AccountActivationController@resendActivationAccount')
    ->name('frontend.auth.set.activation');

    Route::get('/{id}/logout', 'AccountActivationController@logout')
    ->name('frontend.auth.logout');

    Route::get('/{token}/active', 'AccountActivationController@activeAccount')
    ->name('frontend.auth.active.account');
});