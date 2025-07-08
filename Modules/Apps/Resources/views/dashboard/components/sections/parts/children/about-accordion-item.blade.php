<div class="accordion" id="accordionExample">
    @if ($child)
        <x-section-options :page="$page" :section="$child" :isChild="true" />
    @endif

    <h2 class="accordion-header">
        <button class="accordion-button" type="button" data-bs-toggle="collapse"
            data-bs-target="#collapse_{{ $loop->index }}" aria-expanded="true"
            aria-controls="collapse_{{ $loop->index }}">

            <span class="icon me-2 fw-light">+</span>
            {{ getCustomValue($child, 'title_' . locale(), 'العنوان') }}
        </button>
    </h2>
    <div id="collapse_{{ $loop->index }}" class="accordion-collapse collapse" data-bs-parent="#accordionExample">

        <div class="accordion-body">
            {!! getCustomValue($child, 'description_' . locale(), 'التفاصيل') !!}
        </div>
    </div>
</div>
