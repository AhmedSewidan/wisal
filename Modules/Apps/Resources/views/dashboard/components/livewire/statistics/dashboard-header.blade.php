
<div class="row">
    @push('style')
        <style>
            i.fas {
                font-size: 28px;
            }

            .col-20 {
                flex: 0 0 20%;
                max-width: 20%;
            }
        </style>
    @endpush
    <div class="col-6 col-md-3 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-2">
                    <span class="avatar-initial rounded-circle bg-label-primary">
                        <i class="bx bx-male fs-4"></i>
                    </span>
                </div>
                <span class="d-block text-nowrap">@lang('Male')</span>
                <h2 class="mb-0">{{ $data['males'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-2">
                    <span class="avatar-initial rounded-circle bg-label-danger">
                        <i class="bx bx-female fs-4"></i>
                    </span>
                </div>
                <span class="d-block text-nowrap">@lang('Female')</span>
                <h2 class="mb-0">{{ $data['females'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="avatar mx-auto mb-2">
                    <span class="avatar-initial rounded-circle bg-label-warning">
                        <i class="bx bx-package fs-4"></i>
                    </span>
                </div>
                <span class="d-block text-nowrap">@lang('Subscriptions')</span>
                <h2 class="mb-0">{{ $data['subscriptions'] }}</h2>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3 mb-4">
        <a href="{{ route('dashboard.messages.index') }}">
            <div class="card h-100">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded-circle bg-label-success"><i
                                class="bx bx-message fs-4"></i></span>
                    </div>
                    <span class="d-block text-nowrap">@lang('Messages')</span>
                    <h2 class="mb-0">{{ $data['messages'] }}</h2>
                </div>
            </div>
        </a>
    </div>
</div>
