
<td>
  {{$model->id}}
</td>
<td>
  {{$model->title}}
</td>

<td><span class="badge bg-label-{{$model->status ? 'primary' : 'danger'}} me-1">{{__($model->status ? __('Active') : __('Unactive'))}}</span></td>

<td>
  @if($model->header_menu && count($model->header_menu))
  @foreach ($model->header_menu as $space)
    <span class="badge bg-label-success me-1">@lang("page::api.header_menu.$space")</span>
  @endforeach
  @endif
</td>
<td>
  <button type="button" onclick="copyText('FRONT_URL/page/{{$model->slug}}')" class="btn btn-sm btn-icon btn-label-warning">
    <span class="fa fa-copy"></span>
  </button>
  <a href="{{env("APP_FRONTEND") . "/page/$model->slug"}}" target="blank">
    FRONT_URL/page/{{$model->slug}}
  </a>
</td>
<td>
  {{\Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY')}}
</td>
  <td>
    
    <x-datatable-options :mainroute="$mainRoute" :model="$model">
          
      <a class="dropdown-item" href="{{route("dashboard.pages.manage.content",$model->id)}}" >
        <i class="fa-solid fa-bars-progress"></i>  @lang("Manage content")
      </a>
    </x-datatable-options>
  </td>
