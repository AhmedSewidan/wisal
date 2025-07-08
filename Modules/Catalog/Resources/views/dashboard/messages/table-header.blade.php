<th>#</th>
<th>{{ __('Client') }}</th>
<th>{{ __('Message') }}</th>
<th>{{ __('Reply') }}</th>
<th>{{ __('IP address') }}</th>
<th>{{ __('Created at') }}</th>

@if (!$export)
    @if ( $user->can('edit_messages') || $user->can('delete_messages')  || $user->can('block_ips') )
        <th class="hideInPrint">{{ __('authorization::dashboard.roles.datatable.options') }}</th>
    @endif
@endif
