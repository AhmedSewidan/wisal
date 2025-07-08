<div>
    @if (!empty($modelid))
        <div class="modal fade show d-block" id="editModal" tabindex="-1" role="dialog"
             aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">{{ __('تعديل العنصر') }}</h5>
                        <button type="button" class="btn-close" wire:click="closeModal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if (session()->has('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        {!! Form::model($model, [
                            'url' => route("{$mainRoute}update", $modelid),
                            'method' => 'POST',
                            'class' => 'row g-3',
                            'files' => true,
                        ]) !!}

                        @include($formpath, [
                            'model' => $model,
                            'modelData' => $modelData
                        ])

                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">
                                <x-btn-spinner :title="__('حفظ التعديلات')" />
                            </button>
                            <button type="button" class="btn btn-secondary" wire:click="closeModal">
                                {{ __('إغلاق') }}
                            </button>
                        </div>

                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
