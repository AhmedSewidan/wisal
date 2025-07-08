<td>
    {{ $model->id }}
</td>

<td class="td-text-overlay">
    {{ $model->title }}
</td>

</td>

<td class="td-text-overlay">
    {{ $model->description }}
</td>

<td class="td-text-overlay">
    {{ $model->price }}
</td>

<td class="td-text-overlay">
    {{ $model->price_out_egypt }}
</td>

<td class="td-text-overlay">
    {{ $model->price_egp }}
</td>

<td class="td-text-overlay">
    {{ $model->likes_number }}
</td>

<td class="td-text-overlay">
    {{ $model->max_num_likes_per_day }}
</td>

<td>
    <span class="badge bg-label-{{ $model->unlimited_status == 1 ? 'success' : 'danger' }} me-1">
        {{ __($model->unlimited_status == 1 ? __('On') : __('Off')) }}</span>
</td>

<td>
    {{ $model->period_in_days }}
</td>

<td>
    {{ \Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY') }}
</td>

@if (!$export)
    @php
        $editPermission =  $user->can('edit_packages') ? true : false;
        $deletePermission =  $user->can('delete_packages') ? true : false;
        $showPermission =  $user->can('show_subscriptions') ? true : false;
    @endphp
    @if ($editPermission || $deletePermission || $showPermission)
        <td>
            <x-datatable-options :mainroute="$mainRoute" :model="$model" 
                :editstatus="$editPermission" :deletetatus="$deletePermission">
                @if($showPermission)
                    <a class="dropdown-item" href="{{ route('dashboard.packages.show', $model->id) }}">
                        <i class="menu-icon tf-icons bx bx-user-circle"></i> @lang('Subscriptions')
                    </a>
                @endif
            </x-datatable-options>
        </td>
    @endif
@endif
