<th>#</th>
<th>{{ __('Title') }}</th>
<th>{{ __('Description') }}</th>
<th>{{ __('Price in egypt') }}</th> 
<th>{{ __('Price out egypt') }}</th>
<th>{{ __('Price with EGP') }}</th>
<th>{{ __('Likes Number') }}</th>
<th>{{ __('Num likes per day') }}</th>
<th>{{ __('Un Limited Status') }}</th>
<th>{{ __('Period In Days') }}</th>
<th>{{ __('Created at') }}</th>
@if (!$export)
    @if ( $user->can('edit_packages') || $user->can('delete_packages')  || $user->can('show_subscriptions') )
        <th class="hideInPrint">{{ __('authorization::dashboard.roles.datatable.options') }}</th>
    @endif
@endif
