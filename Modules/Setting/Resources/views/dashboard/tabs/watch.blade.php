<div class="tab-pane" id="v-watch" role="tabpanel"
     aria-labelledby="v-watch-tab">
    <div class="form-body">
        <h6 class="card-title">
            @lang("Watch settings")
        </h6>
        <div class="col-md-10">
            
            {!! field()->checkBox('watchs[watch_status]', __('Lesson watch numbers status'),Setting::get('watchs.watch_status'),['class' => 'js-switch',Setting::get('watchs.watch_status') == 'on' ? 'checked' : '' => '']) !!}
            {!! field()->number('watchs[max_watchs_counts]',__('Max watchs count'),Setting::get('watchs.max_watchs_counts')) !!}
            {!! field()->number('watchs[watch_percentage]',__('The playback rate of the video counts for viewing (%)'),Setting::get('watchs.watch_percentage'),['step' => '0.01']) !!}
            {!! field()->checkBox('watchs[earbuds_only]', __('Earbuds only'),Setting::get('watchs.earbuds_only'),['class' => 'js-switch',Setting::get('watchs.earbuds_only') == 'on' ? 'checked' : '' => '']) !!}

        </div>
    </div>
</div>
