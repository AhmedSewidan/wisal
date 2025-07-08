<!-- Menu -->

@inject('request', 'Modules\Catalog\Entities\ClientRequest')

@inject('subscription', 'Modules\User\Entities\Subscription')

@inject('requestPayment', 'Modules\Catalog\Entities\ClientRequestPayment')

@inject('message', 'Modules\Catalog\Entities\Message')

@inject('report', 'Modules\Catalog\Entities\Report')

    {{-- @push('styles') --}}
    <style>
        .hover:hover::after {
            position: absolute;
            top: 100%;
            left: 0;
            background: #333;
            color: white;
            padding: 9px;
            border-radius: 3px;
            white-space: nowrap;
        }

        .waiting-messages:hover::after {
            content: '@lang('Waiting messages')';
        }

        .unread-reports:hover::after {
            content: '@lang('Unread reports')';
        }
    </style>
{{-- @endpush --}}

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

    <div class="app-brand demo" style="background: white; box-shadow: 0px 3px 5px #808080a4;z-index:1000">
        <a href="{{ route('dashboard.home') }}" class="app-brand-link" style="margin: 0px 29px">
            <img src="{{ asset('front/Logo.png') }}" width="135" />
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="bx menu-toggle-icon d-none d-xl-block fs-4 align-middle"></i>
            <i class="bx bx-x d-block d-xl-none bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-divider mt-0"></div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <!-- Dashboards -->
        <li class="menu-item {{ active_menu('home') }}">
            <a href="{{ route('dashboard.home') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>{{ __('apps::dashboard.index.title') }}</div>
            </a>
        </li>

        {{-- Roles --}}
        @can('show_roles')
            <li class="menu-item {{ active_menu('roles') }}">
                <a href="{{ route('dashboard.roles.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-lock-alt"></i>
                    <div>@lang('Roles')</div>
                </a>
            </li>
        @endcan

        {{-- Users --}}
        @can('show_users')
            <li class="menu-item {{ active_menu('users') }}">
                <a href="{{ route('dashboard.users.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user"></i>
                    <div>@lang('Admins')</div>
                </a>
            </li>
        @endcan

        {{-- Clients --}}
        @can('show_clients')
            <li class="menu-item {{ active_menu('clients') }}">
                <a href="{{ route('dashboard.clients.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-user-circle"></i>
                    <div>@lang('Clients')</div>
                </a>
            </li>
        @endcan

        {{-- Client requests --}}
        {{-- @can('show_requests')
            @php
                $statusClass = \Modules\Catalog\Enums\ClientRequestStatus::class;
                $requestsActive = $request->whereIn('status', $statusClass::activeActions)->count();
                $requestsRejected = $request->whereIn('status', $statusClass::rejectedActions)->count();
                $requestsCompleted = $request->whereIn('status', $statusClass::completedActions)->count();
            @endphp
            <li class="menu-item {{ active_menu('dashboard.clientrequests.active') }}">
                <a href="{{ route('dashboard.clientrequests.active', ['req_status' => 'active']) }}"
                    class="menu-link d-flesx justify-content-between">
                    <div><i class="menu-icon tf-icons bx bx-receipt"></i>@lang('Active requests')</div>
                    @if ($requestsActive > 0)
                        <span class="badge rounded-circle fs-6 bg-success text-white" style="padding: 6px;width:30px">
                            {{ $requestsActive }}
                        </span>
                    @endif
                </a>
            </li>
            <li class="menu-item {{ active_menu('dashboard.clientrequests.rejected') }}">
                <a href="{{ route('dashboard.clientrequests.rejected', ['req_status' => 'rejected']) }}"
                    class="menu-link d-flesx justify-content-between">
                    <div><i class="menu-icon tf-icons bx bx-x-circle"></i>@lang('Rejected requests')</div>
                    @if ($requestsRejected > 0)
                        <span class="badge rounded-circle fs-6 bg-danger text-white" style="padding: 6px;width:30px">
                            {{ $requestsRejected }}
                        </span>
                    @endif
                </a>
            </li>
            <li class="menu-item {{ active_menu('dashboard.clientrequests.completed') }}">
                <a href="{{ route('dashboard.clientrequests.completed', ['req_status' => 'completed']) }}"
                    class="menu-link d-flesx justify-content-between">
                    <div><i class="menu-icon tf-icons bx bx-check-circle"></i>@lang('Completed requests')</div>
                    @if ($requestsCompleted > 0)
                        <span class="badge rounded-circle fs-6 bg-primary text-white" style="padding: 6px;width:30px">
                            {{ $requestsCompleted }}
                        </span>
                    @endif
                </a>
            </li>
        @endcan --}}

        {{-- Messages --}}
        @can('show_messages')
            @php
                $waitingMessage = $message->where('message_status', 'in_review')->count();
            @endphp
            <li class="menu-item {{ active_menu('messages') }}">
                <a href="{{ route('dashboard.messages.index') }}" class="menu-link d-flex justify-content-between">
                    <div><i class="menu-icon tf-icons bx bx-message"></i>@lang('Messages')</div>
                    @if ($waitingMessage > 0)
                        <span class="badge rounded-circle fs-6 bg-warning text-white hover waiting-messages"
                            style="padding: 6px;width:30px">
                            {{ $waitingMessage }}
                        </span>
                    @endif
                </a>
            </li>
        @endcan

        {{-- Subscriptions --}}
        {{-- @can('show_requests_packages')
            @php
                $pendingSubscriptions = $subscription->pendingTransactions()->count();
            @endphp
            <li class="menu-item {{ active_menu('subscriptions.transactions.pending') }}">
                <a href="{{ route('dashboard.subscriptions.transactions.pending', ['type' => 'transaction']) }}" class="menu-link d-flex justify-content-between">
                    <div>
                        <i class="fa-regular fa-file-lines" style="font-size: 17px; padding: 1px"></i>
                        @lang('Requests to join packages')
                    </div>
                    @if ($pendingSubscriptions > 0)
                        <span class="badge rounded-circle fs-6 bg-success text-white hover waiting-messages"
                            style="padding: 6px;width:30px">
                            {{ $pendingSubscriptions }}
                        </span>
                    @endif
                </a>
            </li>
        @endcan --}}

        {{-- Meetings --}}
        {{-- @can('show_requests_meetings')
            @php
                $pendingPayments = $requestPayment->pendingTransactions()->count();
            @endphp
            <li class="menu-item {{ active_menu('request-payments.transactions.pending') }}">
                <a href="{{ route('dashboard.request-payments.transactions.pending', ['type' => 'transaction']) }}" class="menu-link d-flex justify-content-between">
                    <div>
                        <i class="fa-solid fa-people-group" style="font-size: 17px; padding: 1px"></i>
                        @lang('Requests for meetings')
                    </div>
                    @if ($pendingPayments > 0)
                        <span class="badge rounded-circle fs-6 bg-success text-white hover waiting-messages"
                            style="padding: 6px;width:30px">
                            {{ $pendingPayments }}
                        </span>
                    @endif
                </a>
            </li>
        @endcan --}}

        {{-- Packages --}}
        {{-- @can('show_packages')
            <li class="menu-item {{ active_menu('packages') }}">
                <a href="{{ route('dashboard.packages.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-package"></i>
                    <div>@lang('Packages')</div>
                </a>
            </li>
        @endcan --}}

        {{-- Reports --}}
        @can('show_reports')
            @php
                $unReadReports = $report->where('read_at', null)->count();
            @endphp
            <li class="menu-item {{ active_menu('reports') }}">
                <a href="{{ route('dashboard.reports.index') }}" class="menu-link d-flesx justify-content-between">
                    <div class="d-flex gap-3"><i class="fa-sharp fa-regular fa-flag fs-5"></i>@lang('Reports')</div>
                    @if ($unReadReports > 0)
                        <span class="badge rounded-circle fs-6 bg-warning text-white hover unread-reports"
                            style="padding: 6px;width:30px">
                            {{ $unReadReports }}
                        </span>
                    @endif
                </a>
            </li>
        @endcan

        {{-- Questions --}}
        @can('show_categories')
            <li class="menu-item {{ active_menu('categories') }}">
                <a href="{{ route('dashboard.categories.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-question-mark"></i>
                    <div>@lang('Questions')</div>
                </a>
            </li>
        @endcan

        {{-- Mobile versions --}}
        @can('show_mobile-versions')
            <li class="menu-item {{ active_menu('mobile-versions') }}">
                <a href="{{ route('dashboard.mobile-versions.index') }}" class="menu-link">
                    <i class="menu-icon fa-solid fa-gears"></i>
                    <div class="ml-4">@lang('Mobile versions')</div>
                </a>
            </li>
        @endcan

        {{-- Settings --}}
        @can('edit_settings')
            <li class="menu-item {{ active_menu('setting') }}">
                <a href="{{ route('dashboard.setting.index') }}" class="menu-link">
                    <i class="menu-icon fa-solid fa-gears"></i>
                    <div class="ml-4">@lang('Settings')</div>
                </a>
            </li>
        @endcan
    </ul>
</aside>
