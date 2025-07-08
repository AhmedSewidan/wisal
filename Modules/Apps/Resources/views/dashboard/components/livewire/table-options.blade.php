<div class="dropdown">
    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
        <i class="bx bx-dots-vertical-rounded"></i>
    </button>
    <div class="dropdown-menu">
        {!! $slot !!}
        @if ($editstatus)
            <a class="dropdown-item" href="{{ route("{$mainroute}edit", $model->id) }}">
                <i class="bx bx-edit-alt me-1"></i> @lang('Edit')
            </a>
        @endif
        @if ($deletetatus)
            <a class="dropdown-item" href="javascript:;"
                onclick="deleteRow('{{ route($mainroute . 'destroy', $model->id) }}')">
                <i class="bx bx-trash me-1"></i> @lang('Delete')
            </a>
        @endif
    </div>
</div>
