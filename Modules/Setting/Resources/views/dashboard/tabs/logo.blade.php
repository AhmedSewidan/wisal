<div class="tab-pane" id="v-logo" role="tabpanel"
     aria-labelledby="v-logo-tab">
    <h6 class="card-title">{{ __('setting::dashboard.settings.form.tabs.logo') }}</h6>
    <div class="col-md-10">
        {!! field()->file('images[logo]' , __('setting::dashboard.settings.form.logo') ,  Setting::get('logo') ? '/'. Setting::get('logo') : null) !!}
    </div>
</div>
