<div class="row">
    @push('styles')
        <style>
            i.fas { font-size: 28px; }
            .col-20 { flex: 0 0 20%; max-width: 20%; }
            .fixed-spinner {
                position: fixed; /* Fix the spinner in place */
                top: 50%; /* Position it at 50% from the top */
                left: 0; /* Position it at 50% from the left */
                transform: translate(-50%, -50%); /* Center it precisely */
                z-index: 9999; /* Ensure it's above other elements */
            }
        </style>
    @endpush

    @php
        $currentStatus = $req['message_status'] ?? ''; // Get the current status from Livewire
    @endphp

    <div class="col-6 col-md-3 mb-4">
        <a href="javascript:void(0);" wire:click="submitMessageStatus('')" class="w-100 p-0 border-0">
            <div class="card h-100 {{ $currentStatus == '' ? 'active-card' : '' }}">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded-circle bg-label-primary">
                            <i class="bx bx-message fs-4"></i>
                        </span>
                    </div>
                    <span class="d-block text-nowrap">@lang('All messages')</span>
                    <h2 class="mb-0">{{ $allMessages ?? 0 }}</h2>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3 mb-4">
        <a href="javascript:void(0);" wire:click="submitMessageStatus('in_review')" class="w-100 p-0 border-0">
            <div class="card h-100 {{ $currentStatus == 'in_review' ? 'active-card' : '' }}">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded-circle bg-label-warning">
                            <i class="bx bx-message-edit fs-4"></i>
                        </span>
                    </div>
                    <span class="d-block text-nowrap">@lang('Waiting messages')</span>
                    <h2 class="mb-0">{{ $inReviewMessages ?? 0 }}</h2>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3 mb-4">
        <a href="javascript:void(0);" wire:click="submitMessageStatus('published')" class="w-100 p-0 border-0">
            <div class="card h-100 {{ $currentStatus == 'published' ? 'active-card' : '' }}">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded-circle bg-label-success">
                            <i class="bx bx-message-check fs-4"></i>
                        </span>
                    </div>
                    <span class="d-block text-nowrap">@lang('General messages')</span>
                    <h2 class="mb-0">{{ $publishedMessages ?? 0 }}</h2>
                </div>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-3 mb-4">
        <a href="javascript:void(0);" wire:click="submitMessageStatus('private')" class="w-100 p-0 border-0">
            <div class="card h-100 {{ $currentStatus == 'private' ? 'active-card' : '' }}">
                <div class="card-body text-center">
                    <div class="avatar mx-auto mb-2">
                        <span class="avatar-initial rounded-circle bg-label-danger">
                            <i class="bx bx-envelope fs-4"></i>
                        </span>
                    </div>
                    <span class="d-block text-nowrap">@lang('Private messages')</span>
                    <h2 class="mb-0">{{ $privateMessages ?? 0 }}</h2>
                </div>
            </div>
        </a>
    </div>
    <span class="fixed-spinner" wire:loading>
        <div class="spinner-border fixed-loader" role="status">
            <span class="sr-only"></span>
        </div>
    </span>
</div>
