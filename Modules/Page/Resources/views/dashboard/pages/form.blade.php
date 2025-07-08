@include('apps::dashboard.components.langNavTabs')

<div class="tab-content" style="padding:0px">
    @foreach (config('laravellocalization.supportedLocales') as $code => $lang)
        <div class="tab-pane fade show {{ ($code == locale()) ? 'active' : '' }}" id="first_{{$code}}" role="tabpanel" aria-labelledby="first_{{$code}}-line-tab">

            {!! field()->text('title['.$code.']',
            __('page::dashboard.pages.form.title').' ( '.(isset(config('field.locales')[$code]) ? config('field.locales')[$code]['native'] : $code).' ) ' ,
                    $model?$model->getTranslation('title' , $code) : null,
                  ['data-name' => 'title.'.$code]
             ) !!}
             
        </div>
    @endforeach
</div>

{!! field()->number('sort', __('Sort'),null) !!}

{!! field()->multiSelect('header_menu', "مكان العرض", Modules\Page\Entities\Page::getHeaderMenu()) !!}

<x-status-input :name="'status'" :title="__('Status')" :checked="$model && $model->status ? 'checked' : (!$model ? 'checked' : '')"/>


@if ($model && $model->trashed())
    <x-status-input :name="'trash_restore'" :title="__('page::dashboard.pages.form.restore')"/>
@endif
