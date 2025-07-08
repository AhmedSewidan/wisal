@include('apps::dashboard.components.langNavTabs')
<div class="tab-content">
    @foreach (config('laravellocalization.supportedLocales') as $code => $lang)
        <div class="tab-pane fade show {{ $code == locale() ? 'active' : '' }}" id="first_{{ $code }}"
            role="tabpanel" aria-labelledby="first_{{ $code }}-line-tab">
            {!! field()->text('title[' . $code . ']', __('Title') . '-' . $code, $model->getTranslation('title', $code), [
                'data-name' => 'title.' . $code,
            ]) !!}

            {!! field()->text(
                'description[' . $code . ']',
                __('Description') . '-' . $code,
                $model->getTranslation('description', $code),
                ['data-name' => 'description.' . $code],
            ) !!}
        </div>
    @endforeach
</div>
<div class="row mb-2">
    <div class="col-md-6">
        {!! field()->number('price', __('Price in egypt'), $model->price, ['step' => '0.01', 'min' => 0]) !!}
    </div>
    <div class="col-md-6">
        {!! field()->number('price_out_egypt', __('Price out egypt'), $model->price_out_egypt, [
            'step' => '0.01',
            'min' => 0,
        ]) !!}
    </div>
    <div class="col-md-6">
        {!! field()->number('price_egp', __('Price with EGP'), $model->price_egp, [
            'step' => '0.01',
            'min' => 0,
        ]) !!}
    </div>
</div>

{!! field()->number('period_in_days', __('Period In Days')) !!}
{!! field()->number('max_num_likes_per_day', __('Num likes per day')) !!}

<x-status-input :name="'unlimited_status'" :title="__('Un Limited Status')" :checked="$model && $model->unlimited_status ? 'checked' : (!$model ? 'checked' : '')" />

<div id="likes_number_field">
    {!! field()->number('likes_number', __('Likes Number')) !!}
</div>

<script>
    function toggleLikes() {
        var checkbox = document.querySelector('input[name="unlimited_status"]');
        var likesField = document.getElementById('likes_number_field');
        likesField.style.display = checkbox.checked ? 'none' : 'block';
        checkbox.onchange = function() {
            likesField.style.display = this.checked ? 'none' : 'block';
        }
    }
    window.onload = toggleLikes;
</script>
