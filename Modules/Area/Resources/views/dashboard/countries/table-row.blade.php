
<td>
  {{$model->id}}
</td>
<td>
  {{$model->title}}
</td>
<td>
  {{$model->iso2}}
</td>

<td><span class="badge bg-label-{{$model->status ? 'primary' : 'danger'}} me-1">{{__($model->status ? __('Active') : __('Unactive'))}}</span></td>

<td>
  {{\Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY')}}
</td>
  <td>
    
    <div class="dropdown">
      <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
        <i class="bx bx-dots-vertical-rounded"></i>
      </button>
      <div class="dropdown-menu">

        <a class="dropdown-item" href="{{route("dashboard.cities.index")}}?country_id={{$model->id}}">
          <i class="fa-solid fa-bars-progress"></i>  {{__('area::dashboard.cities.routes.index')}}
        </a>
        <a class="dropdown-item" href="{{route("{$mainRoute}edit",$model->id)}}" >
          <i class="bx bx-edit-alt me-1"></i> @lang("Edit")
        </a>
        <a class="dropdown-item"  href="javascript:;" onclick="deleteRow('{{route($mainRoute.'destroy',$model->id)}}')">
          <i class="bx bx-trash me-1"></i> @lang("Delete")
        </a>
      </div>
    </div>
  </td>