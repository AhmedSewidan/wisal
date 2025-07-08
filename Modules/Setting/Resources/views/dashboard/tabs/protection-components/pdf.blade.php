@push("style")

@if(true)
<style>
    .bdf-watermark-settings {
        border: 1px solid;
        overflow: hidden;
        text-align: center;
        text-align: center;
        height: 35rem;
        background-color: {{getProtectionData($protectionData,'watermark_background_color') ?? 'white'}};
        padding-top: {{getProtectionData($protectionData,'watermark_padding_top') ?? 1}}px

    }

    .watermark{
         -webkit-transform: rotate({{getProtectionData($protectionData,'watermark_rotate') ?? 0}}deg);
              -moz-transform: rotate(30deg);
              -o-transform: rotate(30deg);
              writing-mode: lr-tb;
              font-size: {{getProtectionData($protectionData,'watermark_font_size') ?? 50}}px;
              color: {{getProtectionData($protectionData,'watermark_color') ?? '#0000006e'}};
        font-weight: {{getProtectionData($protectionData,'watermark_font_weight') ?? 100}};
    }
    </style>
@endif
@endpush

<div class="tab-pane fade" id="pdf_protection" role="tabpanel" aria-labelledby="pdf_protection-tab">
    <div class="row">
        <div class="col-lg-4">
            @php $print_student_data_in_pdf = getProtectionData($protectionData,'courses') ? getProtectionData($protectionData,'courses.print_student_data_in_pdf') : Setting::get('courses.print_student_data_in_pdf') @endphp
            {!! field('settings_js_switch')->checkBox('courses[print_student_data_in_pdf]', __('Print Student Data in Pdf'),$print_student_data_in_pdf,['class' => 'js-switch',$print_student_data_in_pdf == 'on' ? 'checked' : '' => '']) !!}
        </div>
        <div class="col-lg-4">
            {!! field('settings_js_switch')->checkBox(
                'protection[pdf_show_student_name]', 
                __('Show Student Name'),
                getProtectionData($protectionData,'pdf_show_student_name'),
                ['class' => 'js-switch',getProtectionData($protectionData,'pdf_show_student_name') == 'on' ? 'checked' : '' => '']) !!}
        </div>
        <div class="col-lg-4">
            {!! field('settings_js_switch')->checkBox(
                'protection[pdf_show_student_phone]', 
                __('Show Student Phone'),
                getProtectionData($protectionData,'pdf_show_student_phone'),
                ['class' => 'js-switch',getProtectionData($protectionData,'pdf_show_student_phone') == 'on' ? 'checked' : '' => '']) !!}
        </div>

        @if(true)
        <div class="col-lg-4">

            <div class="card pdf-watermark-form">
                <div class="card-body">
                    
                    {!! field('watermark_settings')->number(
                        'protection[watermark_repeat]', 
                        __('Rpeat'),
                        getProtectionData($protectionData,'watermark_repeat') ?? 1,['onkeyup' => 'changeWaterMarkRepeat(this)','max' => '3000']) !!}
                    
                    {!! field('watermark_settings')->number(
                        'protection[watermark_padding_top]', 
                        __('Top space'),
                        getProtectionData($protectionData,'watermark_padding_top') ?? 1,['onkeydown' => 'changeTopPadding(this)']) !!}
                        
                    {!! field('watermark_settings')->select(
                        'protection[watermark_font_weight]', 
                        __('Font weight'),[100 => 'normal',900 => 'Bold'],
                        getProtectionData($protectionData,'watermark_font_weight') ?? 100,["onchange" => 'watermarkFontWeigth(this)']) !!}

                    {!! field('watermark_settings')->number(
                        'protection[watermark_font_size]', 
                        __('Font size'),
                        getProtectionData($protectionData,'watermark_font_size'),['onkeyup' => 'changeFontSize(this)']) !!}
                        
                    {!! field('watermark_settings')->number(
                        'protection[watermark_rotate]', 
                        __('Rotate'),
                        getProtectionData($protectionData,'watermark_rotate'),['onchange' => 'rotateWaterMark(this)','onkeydown' => 'rotateWaterMark(this)']) !!}

                        <div class="form-group row " id="protection[watermark_color]_wrap">
                            <label for="protection[watermark_color]" class="col-md-12" style="white-space: normal;">@lang("Color")</label>
                
                            <div class="col-md-4" style="text-align: center;">
                                <input placeholder="@lang("Color")" value="{{getProtectionData($protectionData,'watermark_color')}}"   onchange="rgba(this,'color','color')" class="form-control watermark-color" type="color">
                                <input type="hidden" class="hidden_input" value="{{getProtectionData($protectionData,'watermark_color')}}" id="protection_watermark_color" name="protection[watermark_color]"/>
                                <span class="help-block" style=""> </span>
                            </div>
                            <div class="col-md-8"  style="text-align: center;">
                               <!-- color -->
                                <input type="range" class="opacity_changer" onchange="rgba(this,'opacity_changer','color')" min="0" max="1" step="0.1">
                                <!-- transparency -->
                            </div>
                        </div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="bdf-watermark-settings">
                <p class="watermark">
                    @for($i = 1; $i <= (getProtectionData($protectionData,'watermark_repeat') ?? 1); $i++) watermark @endfor
                </p>
            </div>
        </div>
        @endif
    </div>
    <input type="hidden" name="courses[for_restart]" value="true"/>

</div>

@push("scripts")

@if(Setting::get('pdf_send_ws') && Setting::get('pdf_send_ws') == 1)
<script>

    function changeWaterMarkRepeat(input){
        let rpeatNumber = parseInt($(input).val());
        $('.watermark').text('');
        for(var i = 1; i <= rpeatNumber; i++){

            $('.watermark').append('watermark ');
        }
        
    }

    function changeTopPadding(input){
        let paddingTop = $(input).val();
        $('.watermark').css('padding-top', `${paddingTop}px`)
        
    }

    function rotateWaterMark(input){
        let rotateNunber = $(input).val();
        $('.watermark').css('-webkit-transform', `rotate(${rotateNunber}deg)`)
        
    }

    function watermarkFontWeigth(input){
        
        let fontWeigth = input.value;
        $('.watermark').css('font-weight', fontWeigth);
        
    }

    function changeFontSize(input){
        let fontSize = $(input).val();
        $('.watermark').css('font-size', `${fontSize}px`)
        
    }
    
    function rgba(input,inputType,colorType){

        if(inputType == 'color'){
            
            var color = $(input).val();
            var opacity = $(input).parent().parent().find(".opacity_changer").val();
        }else{

            var opacity= $(input).val();
            var color = $(input).parent().parent().find(".watermark-color").val();
        }
        
        var hidden_input = $(input).parent().parent().find(".hidden_input");
        var rgbaCol = 'rgba(' + parseInt(color.slice(-6, -4), 16) + ',' + parseInt(color.slice(-4, -2), 16) + ',' + parseInt(color.slice(-2), 16) + ',' + opacity + ')';

        hidden_input.val(rgbaCol);

        if(colorType == 'color'){
            $('.watermark').css('color', rgbaCol)
        }else{

            $('.bdf-watermark-settings').css('background-color', rgbaCol)
        }
    }
</script>
@endif
@endpush