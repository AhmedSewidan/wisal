<th>#</th>
<th>{{ __('Sender') }}</th>
<th>{{ __('Receiver') }}</th>
<th>{{ __('Status') }}</th>
<th>{{ __('Supervisor') }}</th>
<th>{{ __('Meeting url') }}</th>
<th>{{ __('Meeting date') }}</th>
<th>{{ __('Created at') }}</th>
@if (!$export)
    @if ( $user->can('edit_requests') || $user->can('show_feedbacks') )
        <th class="hideInPrint">{{ __('authorization::dashboard.roles.datatable.options') }}</th>
    @endif
@endif
