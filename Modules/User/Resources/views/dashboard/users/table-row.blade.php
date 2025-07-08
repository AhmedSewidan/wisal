
<td>{{$model->id}}</td>
<td>{{$model->name}}</td>
<td>{{$model->email}}</td>
<td>{{$model->mobile}}</td>

<td>
  {{\Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY')}}
</td>

@if (!$export)
  @php
      $editPermission =  $user->can('edit_users') ? true : false;
      $deletePermission =  $user->can('delete_users') ? true : false;
  @endphp
  @if ($editPermission || $deletePermission)
      <td>
          <x-datatable-options :mainroute="$mainRoute" :model="$model" 
              :editstatus="$editPermission" :deletetatus="$deletePermission">
          </x-datatable-options>
      </td>
  @endif
@endif
