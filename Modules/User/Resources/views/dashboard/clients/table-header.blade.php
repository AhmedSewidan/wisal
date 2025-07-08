<th>#</th>
<th>{{__('user::dashboard.clients.datatable.name')}}</th>
<th>{{__('user::dashboard.clients.datatable.email')}}</th>
<th>{{__('user::dashboard.admins.datatable.mobile')}}</th>
<th>@lang('Gender')</th>
<th>@lang('Location')</th>
<th>@lang('Age')</th>
<th>@lang('Length')</th>
<th>@lang('National id')</th>
<th>{{__('user::dashboard.clients.datatable.status')}}</th>
<th>{{__('user::dashboard.clients.datatable.created_at')}}</th>

@if (!$export)
    @if ( $user->can('edit_clients') || $user->can('delete_clients')  || $user->can('block_clients') )
        <th class="hideInPrint">{{ __('authorization::dashboard.roles.datatable.options') }}</th>
    @endif
@endif    