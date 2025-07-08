<div class="container">
    <div class="row">
        <div class=" text-center mt-4">
            <h5 class="fw-bold text-blue mb-3">{{ getCustomValue($section, 'title_' . locale(), 'العنوان') }}</h5>
            @if (getCustomValue($section, 'url', false) || !$section)
                <a href="{{ getCustomValue($section, 'url', '#') }}" class="btn btn-lg blue-btn text-white">
                    {{ getCustomValue($section, 'btn_title_' . locale(), 'اضغط للتسجيل') }}
                </a>
            @endif
        </div>


        {!! getCustomValue($section,('description_'.locale()),"التفاصيل") !!}
    </div>
</div>
