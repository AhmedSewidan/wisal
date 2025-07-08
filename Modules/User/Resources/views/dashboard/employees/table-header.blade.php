<th>#</th>
<th>{{__('user::dashboard.users.datatable.name')}}</th>
<th>{{__('user::dashboard.users.datatable.email')}}</th>
<th>{{__('user::dashboard.users.datatable.mobile')}}</th>
<th>{{__('الفرع')}}</th>
<th>{{__('user::dashboard.users.datatable.created_at')}}</th>
@if (!$export)
<th class="hideInPrint">{{__('user::dashboard.users.datatable.options')}}</th>
@endif