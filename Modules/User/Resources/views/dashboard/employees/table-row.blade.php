
<td>{{$model->id}}</td>
<td>{{$model->name}}</td>
<td>{{$model->email}}</td>
<td>{{$model->mobile}}</td>

<td>
  <div class="demo-inline-spacing">
  @foreach ($model->branches as $branch)
      
  <span class="badge rounded-pill bg-primary">{{$branch->title}}</span>

  @endforeach
</div>
</td>
<td>
  {{\Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY')}}
</td>

@if (!$export)
<td>
  
  <x-datatable-options :mainroute="$mainRoute" :model="$model">  
  </x-datatable-options>
</td>
@endif
