<div>

    @if($user->can('add_categories'))
        <div>
            <button data-bs-target="#createModal" data-bs-toggle="modal" class="btn btn-primary">
                <i class="fas fa-plus d-md-none"></i>
                <span class="d-none d-md-block">{{ __('Add Category') }} </span>
            </button>
        </div>
    @endif

    @php
        $emptyModel = '\Modules\Category\Entities\Category';
        $form_path = 'category::dashboard.categories.form';
        $mainRoute = 'dashboard.categories.';
    @endphp
    <br>
    <div id="accordionPayment" class="accordion accordion-header-primary">
        @if (!count($categories))
            <tr>
                <td colspan="100" class="text-center">
                    <div class="alert alert-warning" role="alert">
                        <h6 class="alert-heading mb-1 text-center">@lang('No data found')</h6>
                    </div>
                </td>
            </tr>
        @endif

        @foreach ($categories as $item)
            <div class="card accordion-item p-4" style="padding: 0px !important;
    border: 1px solid #a8b1bb3b;">

                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#showQuestion-{{ $item->id }}"
                        aria-controls="showQuestion-{{ $item->id }}">
                        <h3 style="margin-bottom: 0;">{{ $item->title }}</h3>
                    </button>
                </h2>

                <div id="showQuestion-{{ $item->id }}" class="accordion-collapse collapse">
                    <div class="accordion-body d-flex flex-column">
                        @if ( $user->can('edit_categories') || $user->can('delete_categories') )
                            <div class="mt-4 d-flex gap-2">
                                @if($user->can('edit_categories'))
                                    <a href="{{ route('dashboard.categories.edit', $item->id) }}"
                                        class="btn btn-sm btn-primary">
                                        @lang('Edit')
                                    </a>
                                @endif

                                @if($user->can('delete_categories'))
                                    <button onclick="deleteRow('{{ route('dashboard.categories.destroy', $item->id) }}')"
                                        class="btn btn-sm btn-danger">
                                        @lang('Delete')
                                    </button>
                                @endif
                            </div>
                        @endif

                        <div class="mt-4">
                            <livewire:category::livewire.dashboard.category-value :categoryId="$item->id" :key="$item->id" />
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <livewire:create-model :mainroute="$mainRoute" :formpath="$form_path" :model="$emptyModel" />
</div>
