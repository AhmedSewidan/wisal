<div class="tab-pane" id="landingpage" role="tabpanel"
     aria-labelledby="landingpage-tab">
    <div class="form-body">
        <h6 class="card-title">
            @lang("Landing page")
        </h6>
        <div class="col-md-10">
            {!! field()->text('app[app_store_url]', __("App store Url"), Setting::get('app.app_store_url')) !!}
            {!! field()->text('app[google_play_url]', __("Google play Url"), Setting::get('app.google_play_url')) !!}
            {!! field()->file('images[app_image_one]' , __('App image one') ,  '/'.Setting::get('app_image_one')) !!}
            {!! field()->file('images[app_image_two]' , __('App image two') ,  '/'.Setting::get('app_image_two')) !!}
            {!! field()->file('images[app_image_three]' , __('App image three') ,  '/'.Setting::get('app_image_three')) !!}
            {!! field()->file('images[website_qrcode]' , __('Website QRCODE') ,  '/'.Setting::get('website_qrcode')) !!}
        </div>
    </div>
</div>
