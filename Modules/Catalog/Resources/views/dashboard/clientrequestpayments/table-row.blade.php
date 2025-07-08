@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" />
    <style>
        .image-container img {
            transition: transform 0.3s ease;
            cursor: pointer;
        }

        .image-container:hover img {
            transform: scale(1.05);
            z-index: 10;
        }

        .image-container {
            width: 70px;
            height: 70px;
            overflow: hidden;
            border-radius: 6px;
        }
    </style>
@endpush
<td>{{ $model->transaction->id }}</td>
<td>
    <div class="image-container">
        <a href="{{ $model->transaction?->getFirstMedia('invoice_photos')?->getUrl() }}"
            data-lightbox="invoice-image-{{ $model->transaction->id }}"
            data-title="{{ $model->transaction?->getFirstMedia('invoice_photos')?->name ?? 'Invoice' }}">
            <img src="{{ $model->transaction?->getFirstMedia('invoice_photos')?->getUrl() }}"
                alt="{{ $model->transaction?->getFirstMedia('invoice_photos')?->name ?? 'Invoice' }}"
                class="img-thumbnail lozad" width="70" height="70">
        </a>
    </div>
</td>
<td>{{ $model->client?->name }}</td>
<td>{{ $model->otherClient?->name }}</td>
<td>{{ $model->transaction->amount }}</td>

<td>
    {{ \Carbon\Carbon::parse($model->transaction->created_at)->locale(locale())->isoFormat('DD MMMM YYYY') }}
</td>

@if (!$export)
    @php
        $showClientPermission = $user->can('show_clients') ? true : false;
        $acceptRejectPermission = $user->can('accept_reject_requests_meetings') ? true : false;
    @endphp
    @if ( $showClientPermission || $acceptRejectPermission)
        <td>
            <x-datatable-options :mainroute="$mainRoute" :model="$model" :editstatus="false" :deletetatus="false">
                @if ($acceptRejectPermission)
                    <a class="dropdown-item" href="javascript:void(0);"
                        onclick="acceptOrReject({{ $model->id }}, {{ $model->transaction?->id }}, 'accept')">
                        <i class="menu-icon fa-solid fa-circle-check"></i> @lang('Accept the request')
                    </a>
                @endif
                @if ($acceptRejectPermission)
                    <a class="dropdown-item" href="javascript:void(0);"
                        onclick="acceptOrReject({{ $model->id }}, {{ $model->transaction?->id }}, 'reject')">
                        <i class="menu-icon fa-solid fa-circle-xmark"></i> @lang('Reject the request')
                    </a>
                @endif
                @if ($showClientPermission)
                    <a class="dropdown-item" href="{{ route('dashboard.clients.edit', $model?->client?->id ?? 0) }}">
                        <i class="menu-icon tf-icons bx bx-user"></i> @lang('Show client')
                    </a>
                @endif
                @if ($showClientPermission)
                    <a class="dropdown-item"
                        href="{{ route('dashboard.clients.edit', $model?->otherClient?->id ?? 0) }}">
                        <i class="menu-icon tf-icons bx bx-user"></i> @lang('Show other client')
                    </a>
                @endif
            </x-datatable-options>
        </td>
    @endif
@endif

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

    <script>
        function acceptOrReject(paymentId, transactionId, action) {
            var _token = '{{ csrf_token() }}';

            var url = action === 'accept' ?
                "{{ route('dashboard.request-payments.accept', ['paymentId' => '__SUB__', 'transactionId' => '__TRANS__']) }}"
                .replace('__SUB__', paymentId)
                .replace('__TRANS__', transactionId) :
                "{{ route('dashboard.request-payments.reject', ['paymentId' => '__SUB__', 'transactionId' => '__TRANS__']) }}"
                .replace('__SUB__', paymentId)
                .replace('__TRANS__', transactionId);

            $.ajax({
                method: 'GET',
                url: url,
                data: {
                    _token: _token
                },
                success: function(msg) {
                    toastr.success(msg[1]);
                    Livewire.dispatch('refresh-page')

                },
                error: function(msg) {
                    toastr.error(msg[1]);
                    Livewire.dispatch('refresh-page')
                }
            });
        }
    </script>
@endpush
