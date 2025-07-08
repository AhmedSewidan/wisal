@extends('apps::dashboard.layouts.app', ['breadcrumb' => [
    url(route('dashboard.home')) => __('apps::dashboard.index.title'),
    url(route('dashboard.clientrequests.index')) => __('Requests'),
    '' => __("Feedbacks")
]])
@section('title', __('Feedbacks'))
@section('content')

    <div class="page-content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped" id="feedbackTable">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('Client') }}</th>
                                        <th>{{ __('Feedback on') }}</th>
                                        <th>{{ __('Note') }}</th>
                                        <th>{{ __('Created at') }}</th>
                                        @canany(['delete_feedbacks'])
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
        var clientRequestId = @json($model->id);
        const translations = {
                admin: @json(__('Admin')),
                client: @json(__('Client')),
                noData: @json(__('No data available to show'))
            };

        $(document).ready(function () {
            // Initial fetch
            fetchData();

        });

        function fetchData() {
            $.ajax({
                url: "{{ route('dashboard.clientrequests.feedbacks.datatable') }}",
                type: "GET",
                data: {
                    client_request_id: clientRequestId 
                },
                success: function (response) {
                    // Clear existing table rows
                    $('#feedbackTable tbody').empty();

                    // Populate table with new data
                    if (response.length > 0) {
                        $.each(response, function (index, item) {
                            var deleteUrl = '{{ route("dashboard.feedbacks.destroy", ":id") }}';
                            deleteUrl = deleteUrl.replace(':id', item.id);
                            var row = `<tr>
                                <td>${item.id}</td>
                                <td>${item.client?.name || '---'}</td>
                                <td>${item.feedbackable?.name} - ${item.feedbackable_type === 'Modules\\User\\Entities\\User' 
                                            ? translations.admin : translations.client }</td>
                                <td>${item.note || '---'}</td>
                                <td>${new Date(item.created_at).toLocaleDateString()}</td>
                                @canany(['delete_feedbacks'])
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i class="bx bx-dots-vertical-rounded"></i>
                                        </button>    
                                        <div class="dropdown-menu">
                                            @can('delete_feedbacks')  
                                            <a class="dropdown-item" href="javascript:;"
                                            onclick="deleteRow('${deleteUrl}')">
                                                <i class="bx bx-trash me-1"></i> @lang('Delete')
                                            </a>        
                                            @endcan                     
                                        </div>
                                    </div>
                                </td>
                                @endcanany
                            </tr>`;
                            $('#feedbackTable tbody').append(row);
                        });
                    } else {
                        $('#feedbackTable tbody').append(`<tr><td colspan="10" class="text-center text-danger">${translations.noData}</td></tr>`);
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
    </script>
@endpush