<th>#</th>
<th>{{ __('Client') }}</th>
<th>{{ __('Report on') }}</th>
<th>{{ __('Reason') }}</th>
<th>{{ __('Read at') }}</th>
<th>{{ __('Created at') }}</th>
@if (!$export)
    @if ( $user->can('delete_reports') )
        <th class="hideInPrint">{{ __('authorization::dashboard.roles.datatable.options') }}</th>
    @endif
@endif
