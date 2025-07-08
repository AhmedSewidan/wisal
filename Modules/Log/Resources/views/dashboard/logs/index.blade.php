@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
     url(route('dashboard.home')) =>  __('apps::dashboard.index.title'),
     '' =>  __('log::dashboard.logs.routes.index'),
]])
@section('content')
    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="row">
                <div class="col-md-12">
                    <div class="portlet light bordered">
                        <div class="portlet-title">
                            <div class="caption font-dark">
                                <i class="icon-settings font-dark"></i>
                                <span class="caption-subject bold uppercase">
                                {{__('log::dashboard.logs.routes.index')}}
                            </span>
                            </div>
                        </div>

                        {{-- DATATABLE CONTENT --}}
                        <div class="portlet-body">
                            <table class="table table-striped table-bordered table-hover" id="dataTable">
                                <thead>
                                <tr>
                                        <th class="hideInPrint">
                                            <a href="javascript:;" onclick="CheckAll()">
                                            {{__('apps::dashboard.buttons.select_all')}}
                                        </a>
                                    </th>
                                    <th>#</th>
                                    <th>{{__('log::dashboard.logs.datatable.title')}}</th>
                                    <th>{{__('log::dashboard.logs.datatable.action')}}</th>
                                    <th>{{__('log::dashboard.logs.datatable.model')}}</th>
                                    <th>{{__('log::dashboard.logs.datatable.user')}}</th>
                                    <th>{{__('log::dashboard.logs.datatable.created_at')}}</th>
                                        <th class="hideInPrint">{{__('log::dashboard.logs.datatable.options')}}</th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <button type="submit" id="deleteChecked" class="btn red btn-sm"
                                        onclick="deleteAllChecked('{{ url(route('dashboard.logs.deletes')) }}')">
                                    {{__('apps::dashboard.datatable.delete_all_btn')}}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('scripts')
    <script>
        function tableGenerate(data = '') {

            var dataTable =
                $('#dataTable').DataTable({
                    "createdRow": function (row, data, dataIndex) {
                        if (data["deleted_at"] != null) {
                            $(row).addClass('danger');
                        }
                    },
                    ajax: {
                        url: "{{ url(route('dashboard.logs.datatable')) }}",
                        type: "GET",
                        data: {
                            req: data,
                        },
                    },
                    language: {
                        url: "//cdn.datatables.net/plug-ins/1.10.16/i18n/{{ucfirst(LaravelLocalization::getCurrentLocaleName())}}.json"
                    },
                    stateSave: true,
                    processing: true,
                    serverSide: true,
                    responsive: !0,
                    order: [[1, "desc"]],
                    columns: [
                        {data: 'id', className: 'dt-center'},
                        {data: 'id', className: 'dt-center'},
                        {data: 'title', className: 'dt-center'},
                        {data: 'action', className: 'dt-center'},
                        {
                            data: "model", className: 'dt-center', orderable: false,
                            render: function (data, type, full, meta) {
                                return '<strong> {{__('log::dashboard.logs.datatable.id')}} : </strong> ' + data +
                                    '<br>' +
                                    '<strong> {{__('log::dashboard.logs.datatable.name')}} : </strong> ' + full.model_name
                            }
                        },
                        {
                            data: "user", className: 'dt-center', orderable: false,
                            render: function (data, type, full, meta) {
                                return '<strong> {{__('log::dashboard.logs.datatable.id')}} : </strong> ' + data.id +
                                    '<br>' +
                                    '<strong> {{__('log::dashboard.logs.datatable.name')}} : </strong> ' + data.name
                            }
                        },
                        {data: 'created_at', className: 'dt-center'},
                        {data: 'id', responsivePriority: 1},
                    ],
                    columnDefs: [
                        {
                            targets: 0,
                            width: '30px',
                            className: 'dt-center',
                            orderable: false,
                            render: function (data, type, full, meta) {
                                return `<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                          <input type="checkbox" value="` + data + `" class="group-checkable" name="ids">
                          <span></span>
                        </label>
                      `;
                            },
                        },

                        {
                            targets: -1,
                            width: '13%',
                            title: '{{__('log::dashboard.logs.datatable.options')}}',
                            className: 'dt-center',
                            orderable: false,
                            render: function (data, type, full, meta) {


                                // Delete
                                var deleteUrl = '{{ route("dashboard.logs.destroy", ":id") }}';
                                deleteUrl = deleteUrl.replace(':id', data);

                                return `
                                            @csrf
                                    <a href="javascript:;" onclick="deleteRow('` + deleteUrl + `')" class="btn btn-sm red">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                    `;
                            },
                        },
                    ],
                    
                    dom: 'Bfrtip',
                    lengthMenu: [
                        [10, 25, 50, 100, 500],
                        ['10', '25', '50', '100', '500']
                    ],
                    buttons: btns
                });
        }

        jQuery(document).ready(function () {
            tableGenerate();
        });
    </script>

    @include('apps::dashboard.js.list-scripts')
@stop
