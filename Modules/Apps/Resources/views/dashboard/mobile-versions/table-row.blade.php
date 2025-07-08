
<td>{{$model->id}}</td>
<td>{{$model->system}}</td>
<td>{{$model->version}}</td>


<td class="td-text-overlay">
  <span class="badge bg-{{ $model->production_status == 1 ? 'success' : 'danger' }} me-1">
     {{ $model->production_status == 1 ? __('Active') : __('Unactive') }}
  </span>
</td>
<td class="td-text-overlay">
  <span class="badge bg-{{ $model->last_version == 1 ? 'success' : 'danger' }} me-1">
     {{ $model->last_version == 1 ? __('Active') : __('Unactive') }}
  </span>
</td>

<td>
  {{\Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY')}}
</td>

@if (!$export)
  @php
      $editPermission =  $user->can('edit_mobile-versions') ? true : false;
      $deletePermission =  $user->can('delete_mobile-versions') ? true : false;
  @endphp
  @if ($editPermission || $deletePermission)
      <td>
          <x-datatable-options :mainroute="$mainRoute" :model="$model" 
              :editstatus="$editPermission" :deletetatus="$deletePermission">
          </x-datatable-options>
      </td>
  @endif
@endif
