@php
    $col = $childrenCount > 4 ? 2 : 12 / $childrenCount;
@endphp
<div class="col-md-{{ $col }} col-lg-{{ $col }} mb-{{ $col }}">

    <div class="card border-0 rounded-0 box-shadow text-blue">
        @if ($child)
            <x-section-options :page="$page" :section="$child" :isChild="true" />
        @endif
        <img class="" src="{{ getCustomValue($child, 'img', '/front/assets/imgs/metting-2.jpeg', true) }}"
            alt="{{ getCustomValue($child, 'title_' . locale(), 'العنوان') }}">
        <div class="card-body mt-4">
            <h6 class="card-title fw-bold pb-3 "> {{ getCustomValue($child, 'title_' . locale(), 'العنوان') }} </h6>

            <p class="card-text pb-3 ">{!! getCustomValue($child, 'description_' . locale(), 'التفاصيل') !!}</p>
            @if (getCustomValue($child, 'url', false) || !$child)
                <a href="{{ getCustomValue($child, 'url', '#') }}" class="text-blue fw-semibold">
                    {{ getCustomValue($child, 'btn_title_' . locale(), 'اقرأ المزيد') }}
                </a>
            @endif
        </div>
    </div>
</div>
