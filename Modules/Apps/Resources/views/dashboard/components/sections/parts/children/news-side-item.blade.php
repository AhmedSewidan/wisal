@if (getCustomValue($child, 'url', false) || !$child)
    <a href="{{ getCustomValue($child, 'url', '#') }}">
        <div class="news-side mb-3 d-flex align-items-center">
            <img src="{{ getCustomValue($child, 'img', '/front/assets/imgs/earth-facts-jpg.jpg ', true) }}"
                alt="#">
            <p class="ms-3">{!! getCustomValue($child, 'description_' . locale(), 'التفاصيل') !!}</p>
        </div>
    </a>
@endif
