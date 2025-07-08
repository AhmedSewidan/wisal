
<ul class="nav nav-pills mb-3" role="tablist">
    @foreach (config('translatable.locales') as $code)
        @php $codeId = isset($concatId) ? ($code . $concatId) : $code; @endphp
        <li class="nav-item">
            <button
                type="button"
                class="nav-link {{ ($code == locale()) ? 'active' : '' }}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#first_{{$codeId}}"
                aria-controls="first_{{$codeId}}"
                aria-selected="@if($code == locale()) true @else false @endif">
                {{ optional(config('field.locales')[$code]) ? config('field.locales')[$code]['native'] : $code }}
            </button>
        </li>
    @endforeach
</ul>