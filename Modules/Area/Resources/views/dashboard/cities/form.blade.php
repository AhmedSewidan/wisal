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
@inject('countries','Modules\Area\Entities\Country')
<div style="display: {{!$model->id && request()->country_id ? 'none':'block'}}">

    {!! field()->select('country_id',  __('Country'),$countries->pluck('title','iso2')->toArray(),$model?->country_id ?? (request()->country_id)) !!}
</div>
{!! field()->number('sort', __('Sort'),null) !!}

<x-status-input :name="'status'" :title="__('Status')" :checked="$model && $model->status ? 'checked' : (!$model ? 'checked' : '')"/>

@if ($model && $model->trashed())
    <x-status-input :name="'trash_restore'" :title="__('page::dashboard.pages.form.restore')"/>
@endif