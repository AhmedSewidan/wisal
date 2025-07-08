<td>{{ $model->id }}</td>
<td>{{ $model->name }}</td>
<td>{{ $model->email }}</td>
<td dir="ltr">{{ $model->phone_code }} {{ $model->phone }}</td>

<td>
    <span class="badge bg-label-{{ $model->profile?->gender === 'male' ? 'primary' : 'success'  }} me-1">
        {{ __(ucfirst($model->profile?->gender)) ?? '---' }}
    </span>
</td>
<td>
    {{ 
        ($model->profile?->country?->title ?? '---') . ' , ' .
        ($model->profile?->state?->title ?? '---' )
    }}
</td>
<td>{{ ($model->profile?->age ?? '---') . ' ' . __('Years old') }}</td>
<td>{{ ($model->profile?->length ?? '---') . ' cm' }}</td>
<td>{{ $model->profile?->national_id ?? '---' }}</td>

<td>
    @php
        $block_status = $model->block_status;
        if ( $block_status == 1 ) {
            $status = __('Blocked');
            $badgeColor = 'danger';
        }elseif ( $model->status == 0 ) {
            $status = __('Waiting');
            $badgeColor = 'warning';
        }else {
            $status = __('Active');
            $badgeColor = 'success';
        }
    @endphp
    <span class="badge bg-label-{{ $badgeColor }} me-1">
        {{ $status }}
    </span>
</td>
<td>
    {{ \Carbon\Carbon::parse($model->created_at)
        ->locale(locale())
        ->isoFormat('DD MMMM YYYY') }}
</td>

@if (!$export)
    @php
        $editPermission =  $user->can('edit_clients') ? true : false;
        $deletePermission =  $user->can('delete_clients') ? true : false;
        $blockPermission =  $user->can('block_clients') ? true : false;
    @endphp
    @if ($editPermission || $deletePermission || $blockPermission)
        <td>
            <x-datatable-options :mainroute="$mainRoute" :model="$model" 
                :editstatus="$editPermission" :deletetatus="$deletePermission">
                @if($blockPermission)
                    <a class="dropdown-item"  href="javascript:void(0)" 
                        onclick="toggleBlockClient({{ $model->id . ',' . $block_status }})">
                        <i class="bx bx-lock{{ $block_status ? '-open text-success' : ' text-danger' }} me-1"></i>
                        {{ $block_status ? __('Un block') : __('Block') }}
                    </a>
                @endif
            </x-datatable-options>
        </td>
    @endif
@endif

@push('scripts')
    <script>
        function toggleBlockClient(id, isBlocked = 1 ) {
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
                            url: "{{ route('dashboard.clients.toggle-block', ['id' => '__ID__']) }}".replace('__ID__', id),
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