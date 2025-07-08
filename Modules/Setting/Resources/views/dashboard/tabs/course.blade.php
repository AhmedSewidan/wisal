<div class="tab-pane" id="v-course" role="tabpanel"
     aria-labelledby="v-course-tab">
    <div class="form-body">
        <h6 class="card-title">
            @lang("Course settings")
        </h6>
        <div class="col-md-10">
            
            {!! field()->select('courses[way_to_by_course_in_app]', __("Way to by course in app"),[

                    'stop_buy_course_from_app' => __('Stop buy course from app'),
                    'by_code' => __('By code'),
                    'by_request_course' => __('By request course'),

                ], Setting::get('courses.way_to_by_course_in_app') ?? 'by_code') !!}

        </div>
    </div>
</div>
