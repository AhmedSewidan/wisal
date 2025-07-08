@include('apps::dashboard.components.langNavTabs')

<div class="tab-content">

    @foreach (config('laravellocalization.supportedLocales') as $code => $lang)
        <div class="tab-pane fade show {{ ($code == locale()) ? 'active' : '' }}" id="first_{{$code}}" role="tabpanel" aria-labelledby="first_{{$code}}-line-tab">
            {!! field()->text('title['.$code.']',
                __('apps::dashboard.homes.form.title').'-'.$code ,
                        $model ? $model->getTranslation('title' , $code) : null,
                      ['data-name' => 'title.'.$code]
                 ) !!}
        </div>
    @endforeach
</div>
@inject('currencies','Modules\Area\Entities\CurrencyCode')
{!! field()->select('iso3', __('Curreny'),$currencies->pluck('name','code')->toArray()) !!}
{!! field()->text('iso2', __('Code'),null) !!}
{!! field()->number('sort', __('Sort'),null) !!}

<x-status-input :name="'status'" :title="__('Status')" :checked="$model && $model->status ? 'checked' : (!$model ? 'checked' : '')"/>

@if ($model && $model->trashed())
    <x-status-input :name="'trash_restore'" :title="__('page::dashboard.pages.form.restore')"/>
@endif