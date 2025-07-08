
<td>
  {{$model->id}}
</td>
<td>
  {{$model->title}}
</td>

<td><span class="badge bg-label-{{$model->status ? 'primary' : 'danger'}} me-1">{{__($model->status ? __('Active') : __('Unactive'))}}</span></td>

<td>
  {{\Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY')}}
</td>
  <td>
    
    <x-datatable-options :mainroute="$mainRoute" :model="$model">

      <a class="dropdown-item" href="{{route("dashboard.cities.index")}}?country_id={{$model->id}}">
        <i class="fa-solid fa-bars-progress"></i>  {{__('area::dashboard.cities.routes.index')}}
      </a>
    </x-datatable-options>
  </td>