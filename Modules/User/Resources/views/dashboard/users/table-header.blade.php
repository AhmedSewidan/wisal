<th>#</th>
<th>{{__('user::dashboard.users.datatable.name')}}</th>
<th>{{__('user::dashboard.users.datatable.email')}}</th>
<th>{{__('user::dashboard.users.datatable.mobile')}}</th>
<th>{{__('user::dashboard.users.datatable.created_at')}}</th>

@if (!$export)
    @if ( $user->can('edit_users') || $user->can('delete_users') )
        <th class="hideInPrint">{{ __('authorization::dashboard.roles.datatable.options') }}</th>
    @endif
@endif