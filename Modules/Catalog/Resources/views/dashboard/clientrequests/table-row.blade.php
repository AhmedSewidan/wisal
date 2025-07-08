<td>
    {{ $model->id }}
</td>

<td class="td-text-overlay">
    {{ $model->sender?->name ?? '---' }}
</td>

</td>

<td class="td-text-overlay">
    {{ $model->receiver?->name ?? '---' }}
</td>

<td class="td-text-overlay">
    @php
        try {
            $enumClass = \Modules\Catalog\Enums\ClientRequestStatus::class;
            $status = $enumClass::label($model->status);
            $color = $enumClass::color($model->status);
        } catch (\Throwable $th) {
            $status = '---';
            $color = 'danger';
        }
    @endphp
    <span class="badge bg-{{ $color }} me-1">
       {{ $status }}
    </span>
</td>

<td class="td-text-overlay">
    {{ $model->user?->name ?? '---' }}
</td>

<td>
    {{ $model->meeting_url ?? '---' }}
</td>

<td>
    {{ $model->meeting_date ?
        \Carbon\Carbon::parse($model->meeting_date)
            ->locale(locale())
            ->isoFormat('DD MMMM YYYY hh:mm A') 
            : '---' }}
</td>
<td>
    {{ \Carbon\Carbon::parse($model->created_at)
            ->locale(locale())
            ->isoFormat('DD MMMM YYYY') }}
</td>

@if (!$export)
    @php
        $editPermission =  $user->can('edit_requests') ? true : false;
        $showPermission =  $user->can('show_feedbacks') ? true : false;
    @endphp
    @if ($editPermission || $showPermission)
        <td>
            <x-datatable-options :mainroute="$mainRoute" :model="$model" 
                :editstatus="$editPermission" :deletetatus="false">
                @if($showPermission)
                    <a class="dropdown-item" href="{{ route('dashboard.clientrequests.show', $model->id) }}">
                        <i class="menu-icon tf-icons bx bx-note"></i> @lang('Feedbacks')
                    </a>
                @endif
            </x-datatable-options>
        </td>
    @endif
@endif
