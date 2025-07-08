<td>
    {{ $model->id }}
</td>

<td class="td-text-overlay">
    {{ $model->client?->name ?? '---' }}
</td>

</td>

<td class="td-text-overlay">
    @switch($model->reportable_type)
        @case('Modules\User\Entities\User')
            {{ $model->reportable?->name . ' - ' . __('Admin') }}
        @break

        @case('Modules\User\Entities\Client')
            {{ $model->reportable?->name . ' - ' . __('Client') }}
        @break

        @case('Modules\Catalog\Entities\ClientRequest')
            {{ __('Request') }}
        @break

        @default
            {{ __('General') }}
    @endswitch
</td>


<td class="text-wrap">
    {{ $model->reason ?? '---' }}
</td>

<td>
    @if ($model->read_at)
        {{ \Carbon\Carbon::parse($model->read_at)->locale(locale())->isoFormat('DD MMMM YYYY - hh:mm A') }}
    @else
        <span class="badge bg-warning me-1">
            {{ __('Unread') }}
        </span>
    @endif
</td>

<td>
    {{ \Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY') }}
</td>

@if (!$export)
    @if ($user->can('delete_reports'))
        <td>
            <x-datatable-options :mainroute="$mainRoute" :model="$model" :editstatus="false">
                @if (!$model->read_at)
                <a class="dropdown-item" href="javascript:;"
                    onclick="readReport('{{ $model->id }}')">
                    <i class="fa fa-eye me-1"></i>
                    @lang('Make as read')
                </a>
                @endif
            </x-datatable-options>
        </td>
    @endif
@endif

@push('scripts')
    <script>
        // DELETE ROW FROM DATATABLE
        function readReport(id = null) {
            if (id) {
                var url = "{{ route('dashboard.reports.read', ':id') }}";
                url = url.replace(':id', id);
                $.ajax({
                    method: 'GET',
                    url: url,
                    success: function(msg) {
                        toastr.success(msg[1]);
                        Livewire.dispatch('refresh-page');
                        refreshDatatable();
                    },
                    error: function(msg) {
                        toastr.success(msg[1]);
                        Livewire.dispatch('refresh-page');
                        refreshDatatable();
                    }
                });
            } else {
                toastr.success("{{ __('Error till catching id') }}");
            }
        }
    </script>
@endpush
