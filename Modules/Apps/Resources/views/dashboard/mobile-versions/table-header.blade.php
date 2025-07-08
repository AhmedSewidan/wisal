<th>#</th>
<th>@lang('System')</th>
<th>@lang('Version')</th>
<th>@lang('Production status')</th>
<th>@lang('Last version')</th>
<th>@lang('Created at')</th>

@if (!$export)
    @if ( $user->can('edit_mobile-versions') || $user->can('delete_mobile-versions') )
        <th class="hideInPrint">{{ __('authorization::dashboard.roles.datatable.options') }}</th>
    @endif
@endif