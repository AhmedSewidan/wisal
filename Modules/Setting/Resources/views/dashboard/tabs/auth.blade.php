<div class="tab-pane" id="v-auth" role="tabpanel"
     aria-labelledby="v-auth-tab">
    <div class="form-body">
        <h6 class="card-title">
            @lang("Auth settings")
        </h6>
        <div class="col-md-10">
            {!! field()->select('auth[login_with]', __("Login With"),[

            'mobile_whatsapp' => __('Mobile Phone and Whatsapp'),
            'mobile_otp_sms' => __('Mobile Phone OTP SMS'),
            'email_password' => __('Email and Password'),

        ], Setting::get('auth.login_with')) !!}
        </div>
    </div>
</div>
