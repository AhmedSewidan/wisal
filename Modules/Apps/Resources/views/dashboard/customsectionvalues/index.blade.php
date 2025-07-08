

@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
     url(route('dashboard.customsections.index')) => __('Frontend Blocks'),
     '' =>  __('Frontend Blocks contents'). '('.$section->title.')',
]])
@section('title', __('Frontend Blocks contents'))
@section('content')
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="home-tab" data-toggle="tab" href="#show" role="tab" aria-controls="show"
               aria-selected="true">
                {{__('apps::dashboard.buttons.show')}}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="profile-tab" data-toggle="tab" href="#addNew" role="tab" aria-controls="addNew"
               aria-selected="false">
                {{__('apps::dashboard.buttons.add_new')}}
            </a>
        </li>
    </ul>
    <div class="tab-content border border-top-0 p-3" id="myTabContent">
        
        <div class="tab-pane fade show active" id="show" role="tabpanel" aria-labelledby="show-tab">
            <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                    <div class="card">
                        <div class="card-body">

                            {{-- DATATABLE CONTENT --}}
                            <div class="table-responsive">
                                <table id="dataTable" class="table">
                                    <thead>
                                    <tr>
                                        <th class="hideInPrint">
                                            <a href="javascript:;" onclick="CheckAll()">
                                                {{__('apps::dashboard.buttons.select_all')}}
                                            </a>
                                        </th>
                                        <th>#</th>
                                        <th>ترتيب الظهور</th>
                                        <th>الحالة</th>
                                        <th>تاريخ الاضافة</th>
                                        <th class="hideInPrint">الخيارات</th>
                                    </tr>
                                    </thead>
                                </table>
                            </div>
                            <br><br>
                            <div class="row">
                                <div class="form-group">
                                    <button type="submit" id="deleteChecked" class="btn btn-danger btn-sm"
                                            onclick="deleteAllChecked('{{ url(route('dashboard.categories.deletes')) }}')">
                                        {{__('apps::dashboard.datatable.delete_all_btn')}}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="addNew" role="tabpanel" aria-labelledby="addNew-tab">
            @include('apps::dashboard.customsectionvalues.create')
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
                        url: "{{ url(route('dashboard.customsectionvalues.datatable')) }}",
                        type: "GET",
                        data: {
                            req: data,
                            custom_section_id: "{{$section->id}}",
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
                        {data: 'order', className: 'dt-center'},
                        {data: 'status', className: 'dt-center'},
                        {data: 'created_at', className: 'dt-center'},
                        {data: 'id'},
                    ],
                    columnDefs: [
                        {
                            targets: 0,
                            width: '30px',
                            className: 'dt-center',
                            orderable: false,
                            render: function (data, type, full, meta) {
                                return `<label class="mt-checkbox mt-checkbox-single mt-checkbox-outline">
                          <input type="checkbox" value="` + data + `" class="group-checkable form-check-input" name="ids">
                          <span></span>
                        </label>
                      `;
                            },
                        },
                        {
                            targets: 3,
                            width: '30px',
                            className: 'dt-center',
                            render: function (data, type, full, meta) {
                                if (data == 1) {
                                    return '<span class="badge badge-success"> {{__('apps::dashboard.datatable.active')}} </span>';
                                } else {
                                    return '<span class="badge badge-danger"> {{__('apps::dashboard.datatable.unactive')}} </span>';
                                }
                            },
                        },
                        {
                            targets: -1,
                            width: '13%',
                            className: 'dt-center',
                            orderable: false,
                            render: function (data, type, full, meta) {

                                // Edit
                                var editUrl = '{{ route("dashboard.customsectionvalues.edit", ":id") }}';
                                editUrl = editUrl.replace(':id', data);

                                // Delete
                                var deleteUrl = '{{ route("dashboard.customsectionvalues.destroy", ":id") }}';
                                deleteUrl = deleteUrl.replace(':id', data);

                                return `
                                    <a href="` + editUrl + `" class="btn btn-success btn-xs" title="Edit">
                                      <i class="fa fa-edit"></i>
                                    </a>
                                        @csrf
                                    <a href="javascript:;" onclick="deleteRow('` + deleteUrl + `')" class="btn btn-danger btn-xs">
                                <i class="fa fa-trash"></i>
                              </a>`;
                            },
                        },
                    ],
                    
                    dom: 'Bfrtip',
                    lengthMenu: [
                        [10, 25, 50, 100, 500],
                        ['10', '25', '50', '100', '500']
                    ],
                    buttons: btns,
                });
        }

        jQuery(document).ready(function () {
            tableGenerate();
        });
    </script>

    @include('apps::dashboard.js.list-scripts')
@stop
