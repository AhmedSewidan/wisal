<div class="tab-pane" id="v-social_media" role="tabpanel"
     aria-labelledby="v-social_media-tab">
    <div class="form-body">
        <h6 class="card-title">{{ __('setting::dashboard.settings.form.tabs.social_media') }}</h6>
        <div class="col-md-10">
            <div class="form-group">
                <label class="col-md-2">
                    {{ __('setting::dashboard.settings.form.facebook') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control" name="social[facebook]" value="{{ Setting::get('social.facebook')}}" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2">
                    {{ __('setting::dashboard.settings.form.twitter') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control" name="social[twitter]" value="{{ Setting::get('social.twitter')}}" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2">
                    {{ __('setting::dashboard.settings.form.instagram') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control" name="social[instagram]" value="{{ Setting::get('social.instagram')}}" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2">
                    {{ __('setting::dashboard.settings.form.linkedin') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control" name="social[linkedin]" value="{{ Setting::get('social.linkedin')}}" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2">
                    {{ __('setting::dashboard.settings.form.youtube') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control" name="social[youtube]" value="{{ Setting::get('social.youtube')}}" />
                </div>
            </div>
            <div class="form-group">
                <label class="col-md-2">
                    {{ __('setting::dashboard.settings.form.snapchat') }}
                </label>
                <div class="col-md-9">
                    <input type="text" class="form-control" name="social[snapchat]" value="{{ Setting::get('social.snapchat')}}" />
                </div>
            </div>
        </div>
    </div>
</div>
