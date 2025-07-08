
@php $protectionData = isset($protectionData) ? $protectionData : Setting::get('protection'); @endphp

<div class="tab-pane" id="protection-settings" role="tabpanel"
     aria-labelledby="protection-settings-tab">
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        @if (!isset($video_protection) || $video_protection)
            
            <li class="nav-item">
                <a class="nav-link active" id="video_protection-tab" data-toggle="tab" href="#video_protection" role="tab" aria-controls="video_protection"
                aria-selected="false">
                @lang("Video Protection")
                </a>
            </li>
        @endif
        @if (!isset($tab_and_ipad_protection) || $tab_and_ipad_protection)
            
            <li class="nav-item">
                <a class="nav-link" id="tab_and_ipad_protection-tab" data-toggle="tab" href="#tab_and_ipad_protection" role="tab" aria-controls="tab_and_ipad_protection"
                aria-selected="true">
                @lang("Tabs and Ipads")
                </a>
            </li>
        @endif
        @if (!isset($pdf_protection) || $pdf_protection)
            
            <li class="nav-item">
                <a class="nav-link" id="pdf_protection-tab" data-toggle="tab" href="#pdf_protection" role="tab" aria-controls="pdf_protection"
                aria-selected="false">
                @lang("PDF Protection")
                </a>
            </li>
        @endif
        @if (!isset($quiz_protection) || $quiz_protection)
            
            <li class="nav-item">
                <a class="nav-link" id="quiz_protection-tab" data-toggle="tab" href="#quiz_protection" role="tab" aria-controls="quiz_protection"
                aria-selected="false">
                @lang("QUIZ Protection")
                </a>
            </li>
        @endif
        @if (!isset($meeting_protection) || $meeting_protection)
            
            <li class="nav-item">
                <a class="nav-link" id="meeting_protection-tab" data-toggle="tab" href="#meeting_protection" role="tab" aria-controls="meeting_protection"
                aria-selected="false">
                @lang("Meeting Protection")
                </a>
            </li>
        @endif
    </ul>

    <div class="tab-content border border-top-0 p-3 card" id="myTabContent">
        @if (!isset($video_protection) || $video_protection)
            
            <div class="tab-pane fade show active" id="video_protection" role="tabpanel" aria-labelledby="video_protection-tab">
                <div class="row">
                    <div class="col-lg-6">
                        {!! field('settings_js_switch')->checkBox(
                            'protection[show_on_video]', 
                            __('Show Student Data on Video'),
                            getProtectionData($protectionData,'show_on_video'),
                            ['class' => 'js-switch',getProtectionData($protectionData,'show_on_video') == 'on' ? 'checked' : '' => '']) !!}
            
                    </div>
                    <div class="col-lg-6">
                        {!! field('settings_js_switch')->checkBox(
                            'protection[show_student_name]', 
                            __('Show Student Name'),
                            getProtectionData($protectionData,'show_student_name'),
                            ['class' => 'js-switch',getProtectionData($protectionData,'show_student_name') == 'on' ? 'checked' : '' => '']) !!}
                    
                    </div>
                    <div class="col-lg-6">
                        
                    {!! field('settings_js_switch')->checkBox(
                        'protection[show_student_phone]', 
                        __('Show Student Phone'),
                        getProtectionData($protectionData,'show_student_phone'),
                        ['class' => 'js-switch',getProtectionData($protectionData,'show_student_phone') == 'on' ? 'checked' : '' => '']) !!}
        
                    </div>
                </div>
                
                
                <div class="col-lg-6">
                    
                    {!! field('settings_js_switch')->checkBox(
                        'protection[show_student_data_moving]', 
                        __('Show Student Data Moving'),
                        getProtectionData($protectionData,'show_student_data_moving'),[
                            'class' => 'js-switch',
                            getProtectionData($protectionData,'show_student_data_moving') == 'on' ? 'checked' : '' => '',
                            'id' => 'show_student_data_moving'
                        ]) !!}
                </div>
                <div class="clearfix"></div>
                <div id="alignment_data" style="display:{{ getProtectionData($protectionData,'show_student_data_moving') == 'on'? 'none' : 'block'}}">
                    {!! field()->select('protection[position]', __("Position"),[

                        'centerLeft' => __('Center Left'),
                        'center' => __('Center'),
                        'bottomRight' => __('Bottom Right'),
                        'bottomLeft' => __('Bottom Left'),
                        'bottomCenter' => __('Bottom Center'),
                        'topRight' => __('Top Right'),
                        'topLeft' => __('Top Left'),
                        'topCenter' => __('Top Center'),

                    ], getProtectionData($protectionData,'position')) !!}

                </div>
                
                <div id="moving_data" style="display:{{ getProtectionData($protectionData,'show_student_data_moving') != 'on'? 'none' : 'block'}}">
                    {!! field()->number('protection[show_data_duration_by_second]',
                        __('Show data duration (Secounds number)'),
                        getProtectionData($protectionData,'show_data_duration_by_second')) !!}
                </div>
                
                {!! field()->number('protection[font_size]',
                __('Font Size'),
                getProtectionData($protectionData,'font_size')) !!}
                <div class="form-group row">
                    <label class="col-md-2">
                        {{ __('Font color') }}
                    </label>
                    <div class="col-md-9">
                        <input type="color" class="form-control" name="protection[font_color]"
                            value="{{ getProtectionData($protectionData,'font_color') }}" />
                    </div>
                </div>
                {!! field('settings_js_switch')->checkBox(
                    'protection[tts_status]', 
                    __('Voice pronunciation settings'),
                    getProtectionData($protectionData,'tts_status'),
                    ['class' => 'js-switch',getProtectionData($protectionData,'tts_status') == 'on' ? 'checked' : '' => '']) !!}

                {!! field()->number('protection[sound_repetition_duration_by_second]',
                __('sound repetition duration (Secounds number)'),
                getProtectionData($protectionData,'sound_repetition_duration_by_second')) !!}
                {!! field()->select('protection[sound_repetition_power]', __("Sound Power"),getListOfNumbers(10), getProtectionData($protectionData,'sound_repetition_power')) !!}
            </div>
        @endif

        @if (!isset($quiz_protection) || $quiz_protection)
            
            <div class="tab-pane fade" id="quiz_protection" role="tabpanel" aria-labelledby="quiz_protection-tab">
                <div class="row">
                    <div class="col-lg-6">
                        {!! field('settings_js_switch')->checkBox(
                            'protection[show_on_quiz]', 
                            __('Show Student Data on Quiz'),
                            getProtectionData($protectionData,'show_on_quiz'),
                            ['class' => 'js-switch',getProtectionData($protectionData,'show_on_quiz') == 'on' ? 'checked' : '' => '']) !!}
                    </div>

                    <div class="col-lg-6">
                        {!! field('settings_js_switch')->checkBox(
                            'protection[quiz_show_student_name]', 
                            __('Show Student Name'),
                            getProtectionData($protectionData,'quiz_show_student_name'),
                            ['class' => 'js-switch',getProtectionData($protectionData,'quiz_show_student_name') == 'on' ? 'checked' : '' => '']) !!}
                    
                    </div>
                    <div class="col-lg-6">
                        
                    {!! field('settings_js_switch')->checkBox(
                        'protection[quiz_show_student_phone]', 
                        __('Show Student Phone'),
                        getProtectionData($protectionData,'quiz_show_student_phone'),
                        ['class' => 'js-switch',getProtectionData($protectionData,'quiz_show_student_phone') == 'on' ? 'checked' : '' => '']) !!}
        
                    </div>
                </div>
                
            
                {!! field()->number('protection[quiz_font_size]',
                __('Font Size'),
                getProtectionData($protectionData,'quiz_font_size')) !!}
                <div class="form-group row">
                    <label class="col-md-2">
                        {{ __('Font color') }}
                    </label>
                    <div class="col-md-9">
                        <input type="color" class="form-control" name="protection[quiz_font_color]"
                            value="{{ getProtectionData($protectionData,'quiz_font_color') }}" />
                    </div>
                </div>
                {!! field()->select(
                    'protection[quiz_degree_of_clarity]', 
                    __('Degree of clarity'),[1 => 1,2 => 2,3 => 3,4 => 4,5 => 5,6 => 6,7 => 7,8 => 8,9 => 9,10 => 10],
                    getProtectionData($protectionData,'quiz_degree_of_clarity')) !!}
                {!! field()->select(
                    'protection[quiz_whatermark_repeat_number]', 
                    __('Number of repeat watermark'),[1 => 1,2 => 2,3 => 3,4 => 4,5 => 5,6 => 6,7 => 7,8 => 8,9 => 9,10 => 10],
                    getProtectionData($protectionData,'quiz_whatermark_repeat_number')) !!}
                {!! field()->select(
                    'protection[quiz_whatermark_rotate]', 
                    __('watermark Rotate'),[
                        0 => __('vertical'),
                        1 => __('Closer to the left'),
                        -1 => __('Closer to the Right'),
                    ],
                    getProtectionData($protectionData,'quiz_whatermark_rotate')) !!}
            </div>
        @endif

        @if (!isset($meeting_protection) || $meeting_protection)
            
            <div class="tab-pane fade" id="meeting_protection" role="tabpanel" aria-labelledby="meeting_protection-tab">
                <div class="row">
                    <div class="col-lg-6">
                        {!! field('settings_js_switch')->checkBox(
                            'protection[show_on_meeting]', 
                            __('Show Student Data on meeting'),
                            getProtectionData($protectionData,'show_on_meeting'),
                            ['class' => 'js-switch',getProtectionData($protectionData,'show_on_meeting') == 'on' ? 'checked' : '' => '']) !!}
                    </div>

                    <div class="col-lg-6">
                        {!! field('settings_js_switch')->checkBox(
                            'protection[meeting_show_student_name]', 
                            __('Show Student Name'),
                            getProtectionData($protectionData,'meeting_show_student_name'),
                            ['class' => 'js-switch',getProtectionData($protectionData,'meeting_show_student_name') == 'on' ? 'checked' : '' => '']) !!}
                    
                    </div>
                    <div class="col-lg-6">
                        
                    {!! field('settings_js_switch')->checkBox(
                        'protection[meeting_show_student_phone]', 
                        __('Show Student Phone'),
                        getProtectionData($protectionData,'meeting_show_student_phone'),
                        ['class' => 'js-switch',getProtectionData($protectionData,'meeting_show_student_phone') == 'on' ? 'checked' : '' => '']) !!}
        
                    </div>
                </div>
                
            
                {!! field()->number('protection[meeting_font_size]',
                __('Font Size'),
                getProtectionData($protectionData,'meeting_font_size')) !!}
                <div class="form-group row">
                    <label class="col-md-2">
                        {{ __('Font color') }}
                    </label>
                    <div class="col-md-9">
                        <input type="color" class="form-control" name="protection[meeting_font_color]"
                            value="{{ getProtectionData($protectionData,'meeting_font_color') }}" />
                    </div>
                </div>
                {!! field()->select(
                    'protection[meeting_degree_of_clarity]', 
                    __('Degree of clarity'),[1 => 1,2 => 2,3 => 3,4 => 4,5 => 5,6 => 6,7 => 7,8 => 8,9 => 9,10 => 10],
                    getProtectionData($protectionData,'meeting_degree_of_clarity')) !!}
                {!! field()->select(
                    'protection[meeting_whatermark_repeat_number]', 
                    __('Number of repeat watermark'),[1 => 1,2 => 2,3 => 3,4 => 4,5 => 5,6 => 6,7 => 7,8 => 8,9 => 9,10 => 10],
                    getProtectionData($protectionData,'meeting_whatermark_repeat_number')) !!}
                {!! field()->select(
                    'protection[meeting_whatermark_rotate]', 
                    __('watermark Rotate'),[
                        0 => __('vertical'),
                        1 => __('Closer to the left'),
                        -1 => __('Closer to the Right'),
                    ],
                    getProtectionData($protectionData,'meeting_whatermark_rotate')) !!}
            </div>
        @endif
            
        @if (!isset($pdf_protection) || $pdf_protection)
            
            @include("setting::dashboard.tabs.protection-components.pdf")
        @endif
            
        @if (!isset($tab_and_ipad_protection) || $tab_and_ipad_protection)
            
            <div class="tab-pane fade" id="tab_and_ipad_protection" role="tabpanel" aria-labelledby="tab_and_ipad_protection-tab">
                <div class="row">
                    <div class="col-lg-6">
                        {!! field('settings_js_switch')->checkBox(
                            'protection[open_in_tab]', 
                            __('Open In Tab'),
                            getProtectionData($protectionData,'open_in_tab'),
                            ['class' => 'js-switch',getProtectionData($protectionData,'open_in_tab') == 'on' ? 'checked' : '' => '']) !!}
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        {!! field('settings_js_switch')->checkBox(
                            'protection[open_in_ipad]', 
                            __('Open In Ipad'),
                            getProtectionData($protectionData,'open_in_ipad'),
                            ['class' => 'js-switch',getProtectionData($protectionData,'open_in_ipad') == 'on' ? 'checked' : '' => '']) !!}
                    </div>
                </div>
            </div>
        @endif



       

    </div> 
</div>


@push('scripts')
    <script>
        document.querySelector('#show_student_data_moving').onchange = function() {
            
            $('#alignment_data').toggle();
            $('#moving_data').toggle();
        };
    </script>
@endpush