<th>#</th>

<th>{{ __('Invoice photo') }}</th>
<th>{{ __('Client') }}</th>
<th>{{ __('Package') }}</th>
<th>{{ __('Price') }}</th>
<th>{{ __('Created at')}}</th>

@if (!$export)
    @if ( $user->can('show_packages') || $user->can('show_clients') || $user->can('accept_reject_requests_packages'))
        <th class="hideInPrint">{{ __('authorization::dashboard.roles.datatable.options') }}</th>
    @endif
@endif

