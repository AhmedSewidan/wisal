@extends('apps::dashboard.layouts.app', ['breadcrumb' => [
    url(route('dashboard.home')) => __('apps::dashboard.index.title'),
    url(route('dashboard.packages.index')) => __('Packages'),
    '' => __("Subscriptions")
]])
@section('title', __('Subscriptions'))
@section('content')

    <div class="page-content-wrapper">
        <div class="row mt-2">
            <div class="col-lg-12 col-xl-12 grid-margin grid-margin-xl-0 stretch-card mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline mb-2">
                            <h6 class="card-title mb-2">{{__('Package title')}} : {{ $model->title ?? '' }}</h6>
                        </div>
                        <div class="d-flex flex-column">
                            <div class="w-100">
                                <h6 class="fw-normal text-body mb-3">
                                    {{__('Description')}} : 
                                    {{ $model->description  }}
                                </h6>
                                <h6 class="fw-normal text-body mb-3">
                                    {{__('Price in egypt')}} : {{ $model->price ?? '' }}
                                </h6>
                                <h6 class="fw-normal text-body mb-3">
                                    {{__('Price out egypt')}} : {{ $model->price_out_egypt ?? '' }}
                                </h6>
                                <h6 class="fw-normal text-body mb-3">
                                    {{ __('Price with EGP') }} : {{ $model->price_egp ?? '' }}
                                </h6>
                                <h6 class="fw-normal text-body mb-3">
                                    {{__('Likes Number')}} : 
                                    {{ $model->likes_number  }}
                                </h6>
                                <h6 class="fw-normal text-body mb-3">
                                    {{ __('Num likes per day') }} : 
                                    {{ $model->max_num_likes_per_day }}
                                </h6>
                                <h6 class="fw-normal text-body mb-3">
                                    {{__('Period In Days')}} : 
                                    {{ $model->period_in_days  }}
                                </h6>
                                <p class="text-muted tx-13 mt-3">
                                    {{__('user::dashboard.clients.general.status')}} :
                                    <span class="badge bg-label-{{ $model->unlimited_status == 1 ? 'success' : 'danger' }} me-1">
                                        {{ __($model->unlimited_status == 1 ? __('Unlimited') : __('Limited')) }}
                                    </span>
                                </p>
                                <h6 class="fw-normal text-body mb-3">
                                    {{__('user::dashboard.clients.datatable.created_at')}} :
                                    {{ \Carbon\Carbon::parse($model->created_at)->locale(locale())->isoFormat('DD MMMM YYYY') }}
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <br>
    </div>
    <div class="page-content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped" id="subscriptionsTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Client') }}</th>
                                        <th>{{ __('Likes Number') }}</th>
                                        <th>{{ __('Max likes number') }}</th>
                                        <th>{{ __('Unlimited status') }}</th>
                                        <th>{{ __('Price') }}</th>
                                        <th>{{ __('Currency') }}</th>
                                        <th>{{ __('Expire at') }}</th>
                                        @canany(['delete_subscriptions', 'cancel_subscriptions'])
                                            <th>{{ __('Options') }}</th>
                                        @endcanany
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@stop

@push('scripts')
    <script>
        var package_id = @json($model->id);
        const translations = {
                on: @json(__('On')),
                off: @json(__('Off')),
                noData: @json(__('No data available to show'))
            };

        $(document).ready(function () {
            // Initial fetch
            fetchData();

        });

        function fetchData() {
            $.ajax({
                url: "{{ route('dashboard.package.subscriptions.datatable') }}",
                type: "GET",
                data: {
                    package_id: package_id 
                },
                success: function (response) {
                    // Clear existing table rows
                    $('#subscriptionsTable tbody').empty();

                    // Populate table with new data
                    if (response.length > 0) {
                        $.each(response, function (index, item) {
                            var deleteUrl = '{{ route("dashboard.subscriptions.destroy", ":id") }}';
                            deleteUrl = deleteUrl.replace(':id', item.id);
                            var cancelUrl = '{{ route("dashboard.subscriptions.cancel", ":id") }}';
                            cancelUrl = cancelUrl.replace(':id', item.id);
                            var row = `<tr>
                                <td>${item.id}</td>
                                <td>${item.client?.name || '---'}</td>
                                <td>${item.likes_count}</td>
                                <td>${item.is_unlimited ? '---' : item.max_likes_number}</td>
                                <td>
                                    <span class="badge bg-label-${item.is_unlimited  == 1 ? 'success' : 'danger' } me-1">
                                        ${item.is_unlimited == 1 ? translations.on : translations.off }
                                    </span>
                                </td>
                                <td>${item.billing_data['price']}</td>
                                <td>${item.billing_data['currency'] ?? 'USD'}</td>
                                <td>
                                    ${item.expire_at ? moment(item.expire_at).locale('{{ app()->getLocale() }}').format('DD MMMM YYYY') : '---'}
                                </td>
                                @canany(['delete_subscriptions', 'cancel_subscriptions'])
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>    
                                        <div class="dropdown-menu">
                                            @can('delete_subscriptions')
                                                <a class="dropdown-item" href="javascript:;"
                                                    onclick="deleteRow('${deleteUrl}')">
                                                    <i class="bx bx-trash me-1"></i>
                                                    @lang('Delete')
                                                </a>
                                            @endcan    
                                            @can('cancel_subscriptions')    
                                                <a class="dropdown-item" href="javascript:;"
                                                    onclick="cancelSubscription('${cancelUrl}')">
                                                    <i class="fa-solid fa-xmark me-1"></i>
                                                    @lang('Cancel subscription')
                                                </a>
                                            @endcan   
                                        </div>
                                    </div>
                                </td>
                                @endcanany
                            </tr>`;
                            $('#subscriptionsTable tbody').append(row);
                        });
                    } else {
                        $('#subscriptionsTable tbody').append(`<tr><td colspan="10" class="text-center text-danger">${translations.noData}</td></tr>`);
                    }
                },
                error: function (xhr) {
                    console.error('Error fetching data:', xhr.responseText);
                }
            });
        }

        function refreshDatatable(){
            fetchData();
        }

        function cancelSubscription(url) {
            bootbox.confirm({
                message: '{{ __("Do you want to cancel the subscription already?") }}',
                buttons: {
                    confirm: {
                        label: '{{ __('apps::dashboard.buttons.yes') }}',
                        className: 'btn-success'
                    },
                    cancel: {
                        label: '{{ __('apps::dashboard.buttons.no') }}',
                        className: 'btn-danger'
                    }
                },

                callback: function(result) {
                    if (result) {

                        $.ajax({
                            method: 'GET',
                            url: url,
                            success: function(msg) {
                                toastr.success(msg[1]);
                                refreshDatatable();

                            },
                            error: function(msg) {
                                toastr.error(msg[1]);
                                refreshDatatable();
                            }
                        });

                    }
                }
            });
        }
    </script>
@endpush