<div>
    <div class="list-group">
        @foreach ($values as $value)
            @if ($editmode && $editValueId == $value->id)
                <div class="list-group-item list-group-item-action d-flex align-items-center cursor-pointer">
                    <div class="w-100">
                        <div class="d-flex justify-content-between">
                            <div class="user-info">
                                @php $uniqueId = 'edit_value_'.$value->id.'_'.$categoryId; @endphp
                                @include('apps::dashboard.components.langNavTabs', [
                                    'concatId' => $uniqueId,
                                ])

                                <div class="tab-content">
                                    @foreach (config('translatable.locales') as $code)
                                        @php $codeId = $code.$uniqueId; @endphp
                                        <div class="tab-pane fade {{ $code == locale() ? 'show active' : '' }}"
                                            id="first_{{ $codeId }}" role="tabpanel">
                                            <input type="text" wire:model="editValue.{{ $code }}"
                                                class="form-control"
                                                placeholder="@lang('Enter a value') {{ strtoupper($code) }}">
                                        </div>
                                    @endforeach

                                    <div class="mb-3">
                                        <label for="editFormFile" class="form-label">@lang('Edit Icon')</label>
                                        <input type="file" wire:model="editIcon"
                                            class="form-control @error('editIcon') is-invalid @enderror"
                                            id="editFormFile" accept="image/*">

                                        @if ($editIcon)
                                            <small class="text-muted d-block mt-1">
                                                @lang('Selected file'):
                                                @if (is_string($editIcon))
                                                    <img src="{{ asset($editIcon) }}" alt="Icon"
                                                        class="img-thumbnail" width="50">
                                                    {{ basename($editIcon) }}
                                                @else
                                                    <img src="{{ $editIcon->temporaryUrl() }}" alt="Icon"
                                                        class="img-thumbnail" width="50">
                                                    {{ $editIcon->getClientOriginalName() }}
                                                @endif
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="add-btn">
                                <button wire:click="updateValue" class="btn btn-sm btn-success">
                                    @lang('Update')
                                </button>
                                <button wire:click="resetEdit" class="btn btn-sm btn-danger">
                                    @lang('Cancel')
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            @else
                <div class="list-group-item list-group-item-action d-flex align-items-center cursor-pointer">
                    <div class="w-100">
                        <div class="d-flex justify-content-between">
                            <div class="user-info">

                                <div class="d-flex align-items-center">
                                    @if ($value->getFirstMediaUrl('icon'))
                                        <img src="{{ $value->getFirstMediaUrl('icon') }}" class="rounded-circle me-2"
                                            width="30" height="30">
                                    @endif
                                    <h6 class="mb-1">{{ $value->getTranslation('value', locale()) }}</h6>
                                </div>

                            </div>
                            @if ( $user->can('edit_categories') || $user->can('delete_categories') )
                                <div class="add-btn">
                                    @if($user->can('edit_categories'))
                                        <button wire:click="editValueClick('{{ $value->id }}')"
                                            class="btn btn-sm btn-primary">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                    @endif
    
                                    @if($user->can('delete_categories'))
                                        <button onclick="confirmDelete({{ $value->id }})" class="btn btn-sm btn-danger">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    @if($user->can('add_categories'))
        <div class="my-4 card">
            <h5 class="card-header">@lang('Add Answer')</h5>
            <div class="card-body" wire:ignore>
                @php $uniqueAddId = 'add_value_'.$categoryId.'_'.time(); @endphp
                @include('apps::dashboard.components.langNavTabs', ['concatId' => $uniqueAddId])

                <div class="tab-content">
                    @foreach (config('translatable.locales') as $code)
                        @php $codeId = $code.$uniqueAddId; @endphp
                        <div class="tab-pane fade {{ $code == locale() ? 'show active' : '' }}"
                            id="first_{{ $codeId }}" role="tabpanel">

                            <input type="text" wire:model="value.{{ $code }}" class="form-control"
                                placeholder="@lang('Enter a value') {{ strtoupper($code) }}">

                        </div>
                        @error("value.$code")
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    @endforeach
                </div>
                <br>

                <div class="mb-3">
                    <label for="formFile" class="form-label">@lang('Icon')</label>
                    <input type="file" wire:model="icon" class="form-control @error('icon') is-invalid @enderror"
                        id="formFile" accept=".svg">
                    @error('icon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if ($icon)
                        <small class="text-muted d-block mt-1">
                            @lang('Selected file'): {{ $icon->getClientOriginalName() }}
                        </small>
                    @endif
                </div>

                <button wire:click="saveValue" class="btn btn-primary mt-2">
                    @lang('Confirm')
                </button>

            </div>
        </div>
    @endif

    <script>
        function confirmDelete(id) {
            var _token = "{{ csrf_token() }}";
            bootbox.confirm({
                message: '{{ __('apps::dashboard.messages.delete') }}',
                buttons: {
                    confirm: {
                        label: '{{ __('apps::dashboard.buttons.yes') }}',
                        className: 'btn-success'
                    },
                    cancel: {
                        label: '{{ __('apps::dashboard.buttons.no') }}',
                        className: 'btn-danger'
                    }
                },
                callback: function(result) {
                    if (result) {
                        // Call Livewire method
                        Livewire.dispatch('delete-item', {
                            id: id
                        });
                    }
                }
            });
        }
    </script>
</div>
