@include('apps::dashboard.components.langNavTabs')

<div class="tab-content">
    @foreach (config('laravellocalization.supportedLocales') as $code => $lang)
        <div class="tab-pane fade show {{ $code == locale() ? 'active' : '' }}" id="first_{{ $code }}"
            role="tabpanel" aria-labelledby="first_{{ $code }}-line-tab">
            {!! field()->text(
                'title[' . $code . ']',
                __('apps::dashboard.homes.form.title') . '-' . $code,
                $model->getTranslation('title', $code),
                ['data-name' => 'title.' . $code],
            ) !!}
            {!! field()->text(
                'question[' . $code . ']',
                __('Question') . '-' . $code,
                $model->getTranslation('question', $code),
                ['data-name' => 'question.' . $code],
            ) !!}
        </div>
    @endforeach
</div>

<div class="row mb-3 mt-3">
    <div class="col-6">
        {!! field()->number('max_num_choices', __('Max num choices in registeration'), $model->max_num_choices, [
            'step' => '1',
            'min' => 0,
        ]) !!}
    </div>
    <div class="col-6">
        {!! field()->number(
            'max_num_choices_in_filter',
            __('Max num choices in search'),
            $model->max_num_choices_in_filter,
            [
                'step' => '1',
                'min' => 0,
            ],
        ) !!}
    </div>
</div>

<div class="row mb-3 mt-3">
    <div class="col-6">
        <x-status-input :name="'show_in_register'" :title="__('Show in Register')" :checked="$model && $model->show_in_register ? 'checked' : (!$model ? 'checked' : '')" />

    </div>
    <div class="col-6">
        <x-status-input :name="'show_in_filter'" :title="__('Show in Filter')" :checked="$model && $model->show_in_filter ? 'checked' : (!$model ? 'checked' : '')" />

    </div>
</div>
