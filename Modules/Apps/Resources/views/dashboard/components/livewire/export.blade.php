@php
  $mainRoute = $data['mainRoute'];
  $export = true;
@endphp
<table class="table">
  <thead>
    <tr>
      @include($data['header_cols'])
    </tr>
  </thead>
  <tbody class="table-border-bottom-0" >
    @if(count($data['data']))

      @foreach ($data['data'] as $model)
        <tr wire:key="model-{{ $model->id }}">
          @include($data['table_row'],['model' => $model])
        </tr>   
      @endforeach

    @else
      <tr> 
        <td colspan="100" class="text-center">
          <div class="alert alert-warning" role="alert">
            <h6 class="alert-heading mb-1">@lang("No data found")</h6>
          </div>
        </td>
      </tr>
    @endif
  </tbody>
</table>