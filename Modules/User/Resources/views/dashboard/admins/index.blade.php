@extends('apps::dashboard.layouts.app')
@section('title', __('user::dashboard.admins.index.title'))
@section('content')


<ul class="nav nav-tabs" id="myTab" role="tablist">
  <li class="nav-item">
      <a class="nav-link active" id="home-tab" data-toggle="tab" href="#show" role="tab" aria-controls="show"
      aria-selected="true">
          {{__('apps::dashboard.buttons.show')}}
      </a>
  </li>

  @can('add_admins')
      <li class="nav-item">
          <a class="nav-link" id="profile-tab" data-toggle="tab" href="#addNew" role="tab" aria-controls="addNew"
          aria-selected="false">
              {{__('apps::dashboard.buttons.add_new')}}
          </a>
      </li>
  @endcan
</ul>


<div class="tab-content border border-top-0 p-3" id="myTabContent">
  <div class="tab-pane fade show active" id="show" role="tabpanel" aria-labelledby="show-tab">
      <x-dashboard-filter>
        <div class="col-md-3">
        {!! field('search')->select('roles',__('user::dashboard.admins.datatable.role'), $roles->pluck('display_name','id')->toArray())!!}
        </div>
      </x-dashboard-filter>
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
                                  <th>{{__('user::dashboard.admins.datatable.image')}}</th>
                                  <th>{{__('user::dashboard.admins.datatable.name')}}</th>
                                  <th>{{__('user::dashboard.admins.datatable.email')}}</th>
                                  <th>{{__('user::dashboard.admins.datatable.mobile')}}</th>
                                  <th>{{__('user::dashboard.admins.datatable.created_at')}}</th>
                                  <th class="hideInPrint">{{__('user::dashboard.admins.datatable.options')}}</th>
                              </tr>
                              </thead>
                          </table>
                      </div>
                      <br><br>
                      <div class="row">
                          <div class="form-group">
                              <button type="submit" id="deleteChecked" class="btn btn-danger btn-sm"
                                      onclick="deleteAllChecked('{{ url(route('dashboard.admins.deletes')) }}')">
                                  {{__('apps::dashboard.datatable.delete_all_btn')}}
                              </button>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>

  @can('add_admins')
      <div class="tab-pane fade" id="addNew" role="tabpanel" aria-labelledby="addNew-tab">
          @include('user::dashboard.admins.create')
      </div>
  @endcan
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
              url: "{{ url(route('dashboard.admins.datatable')) }}",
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
              {data: 'id' 		 	        , className: 'dt-center'},
              {data: 'id' 		 	        , className: 'dt-center'},
              { data: "image" ,orderable: false , width: "1%",
                render: function(data, type, row){
                  return '<img src="'+data+'" width="50px"/>'
                }
              },
              {data: 'name' 			      , className: 'dt-center'},
              {data: 'email' 	          , className: 'dt-center'},
              {data: 'mobile' 	        , className: 'dt-center'},
              {data: 'created_at' 		  , className: 'dt-center'},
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
            <input type="checkbox" value="` + data + `" class="group-checkable" name="ids">
            <span></span>
          </label>
        `;
                  },
              },
              {
                  targets: -1,
                  width: '13%',
                  title: '{{__('authorization::dashboard.roles.datatable.options')}}',
                  className: 'dt-center',
                  orderable: false,
                  render: function (data, type, full, meta) {

                      // Edit
                      var editUrl = '{{ route("dashboard.admins.edit", ":id") }}';
                      editUrl = editUrl.replace(':id', data);

                      // Delete
                      var deleteUrl = '{{ route("dashboard.admins.destroy", ":id") }}';
                      deleteUrl = deleteUrl.replace(':id', data);


                      return `
                          @can('edit_admins')
                      <a href="` + editUrl + `" class="btn btn-success btn-xs" title="Edit">
                                <i class="fa fa-edit"></i>
                              </a>
                          @endcan

                      @can('delete_admins')
                      @csrf
                      <a href="javascript:;" onclick="deleteRow('` + deleteUrl + `')" class="btn btn-danger btn-xs">
                                  <i class="fa fa-trash"></i>
                              </a>
                          @endcan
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

  jQuery(document).ready(function() {
  	tableGenerate();
  });
  </script>

  @include('apps::dashboard.js.list-scripts')
@stop
