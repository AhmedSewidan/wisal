

@if(isset(\Modules\Apps\Entities\FrontSection::TYPES[$section->type]))
    @foreach ( \Modules\Apps\Entities\FrontSection::TYPES[$section->type] as $field)
        @php $type = $field['type'] @endphp
        
        @switch($type)

            @case('select')
                
                {!! field()->$type("values[{$field['key']}]",$field['name'][locale()],
                
                \Modules\Apps\Entities\FrontSection::buildSelect($field['values'])) !!}
                @break
            @case('file')
                
                {!! field()->$type($field['key'],$field['name'][locale()], $model->getFirstMediaUrl($field['key']))!!}
                @break
                
            @default
                {!! field()->$type("values[{$field['key']}]",$field['name'][locale()])!!}
                @break
                
        @endswitch
    @endforeach
@endif
<input type="hidden" value="{{$section->id}}" name="custom_section_id">

{!! field()->number('order', __('apps::dashboard.app_homes.form.order'), $section->order ?? null) !!}

{!! field()->checkBox('status', __('apps::dashboard.app_homes.form.status'),null,['class' => 'js-switch']) !!}
