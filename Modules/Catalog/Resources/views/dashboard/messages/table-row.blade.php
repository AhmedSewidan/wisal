<td>
    {{ $model->id }}
</td>

<td class="td-text-overlay">
    {{ $model?->client?->name ?? __('Anonymous') }}
</td>

</td>

<td class="td-text-overlay">
    {{ $model->message }}
</td>

<td class="td-text-overlay">
    {{ $model->reply ?? '---' }}
</td>

<td class="td-text-overlay">
    {{ $model->ip_address ?? '---'}}
    @if ($model->is_ip_blocked)
        <span class="badge bg-label-danger me-1">
            @lang('Blocked')
        </span>
    @endif

</td>


<td>
    {{ \Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY') }}
</td>

@if (!$export)
    @php
        $editPermission =  $user->can('edit_messages') ? true : false;
        $deletePermission =  $user->can('delete_messages') ? true : false;
        $blockPermission =  $user->can('block_ips') ? true : false;
    @endphp
    @if ($editPermission || $deletePermission || $blockPermission)
        <td>
            <x-datatable-options :mainroute="$mainRoute" :model="$model" 
                :editstatus="false" :deletetatus="$deletePermission">
                @if($blockPermission)
                    <a class="dropdown-item"  href="javascript:void(0)" onclick="toggleBlockIp('{{ $model->ip_address}}', {{ $model->is_ip_blocked ? 1 : 0 }})">
                        <i class="bx bx-lock{{ $model->is_ip_blocked ? '-open text-success' : ' text-danger' }} me-1"></i>
                        {{ $model->is_ip_blocked ? __('Un block IP') : __('Block IP') }}
                    </a>
                @endif
                @if($editPermission)
                    <a class="dropdown-item" href="{{ route("{$mainRoute}edit", $model->id) }}">
                        <i class="bx bx-reply me-1"></i> @lang('Reply')
                    </a>
                @endif
            </x-datatable-options>
        </td>
    @endif
@endif

@push('scripts')
    <script>
        function toggleBlockIp(ip, isBlocked = 1) {
            var _token = "{{ csrf_token() }}";
            var message = isBlocked 
                ? '{{ __("Are you sure to break the block on this IP ?") }} <i class="text-success bx bx-lock-open me-1"></i>'
                : '{{ __("Are you sure that you want to block this IP ?") }} <i class="text-danger bx bx-lock me-1"></i>';

            bootbox.confirm({
                message: message,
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

                        $.ajax({
                            method: 'GET',
                            url: "{{ route('dashboard.block-ips.block', ['ip' => '__ID__']) }}".replace('__ID__', ip),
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
                }
            });
        }
    </script>    
@endpush