<td>
    {{ $model->id }}
</td>
<td class="td-text-overlay">
    {{ $model->display_name }}
</td>

<td>
    {{ \Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY') }}
</td>

@if (!$export)
    @php
        $editPermission = $user->can('edit_roles') ? true : false;
        $deletePermission = $user->can('delete_roles') ? true : false;
    @endphp
    @if ($editPermission || $deletePermission)
        <td>
            <x-datatable-options :mainroute="$mainRoute" :model="$model" :editstatus="$editPermission" :deletetatus="$deletePermission">
            </x-datatable-options>
        </td>
    @endif
@endif
