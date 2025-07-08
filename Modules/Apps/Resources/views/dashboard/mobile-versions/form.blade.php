

{!! field()->select('system', __('System'), [
    'android' => 'android',
    'ios' => 'ios',
]) !!}
{!! field()->text('version', __('Version')) !!}
<div class="row">
    <div class="col-md-6">
        <x-status-input :name="'production_status'" :title="__('Production status')" :checked="$model && $model->production_status ? 'checked' : (!$model ? 'checked' : '')"/>
    </div>
    <div class="col-md-6">
        <x-status-input :name="'last_version'" :title="__('Last version')" :checked="$model && $model->last_version ? 'checked' : (!$model ? 'checked' : '')"/>
    </div>
</div>