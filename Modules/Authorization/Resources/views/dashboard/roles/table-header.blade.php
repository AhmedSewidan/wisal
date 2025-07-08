<th>#</th>
<th>{{__('authorization::dashboard.roles.datatable.title')}}</th>
<th>{{__('authorization::dashboard.roles.datatable.created_at')}}</th>

@if (!$export)
    @if ( $user->can('edit_roles') || $user->can('delete_roles') )
        <th class="hideInPrint">{{ __('authorization::dashboard.roles.datatable.options') }}</th>
    @endif
@endif