<th>#</th>

<th>{{ __('Invoice photo') }}</th>
<th>{{ __('Client') }}</th>
<th>{{ __('Other client') }}</th>
<th>{{ __('Price') }}</th>
<th>{{ __('Created at')}}</th>

@if (!$export)
    @if ( $user->can('show_clients') || $user->can('accept_reject_requests_meetings') )
        <th class="hideInPrint">{{ __('authorization::dashboard.roles.datatable.options') }}</th>
    @endif
@endif

