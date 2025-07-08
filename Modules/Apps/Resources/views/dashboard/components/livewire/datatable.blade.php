<div>

  <div class="card" style="padding: 10px 20px;">

    <div class="mt-3">
      <div class="btn-group" role="group" aria-label="Basic example">

        @if($addnewstatus)

          <button
            type="button"
            class="btn btn-sm btn-secondary"

            data-bs-toggle="modal"
            data-bs-target="#createModal"
            >
            <i class="bx bx-plus me-sm-1"></i>
            @lang("Add New")
          </button>
        @endif

        <button type="button" class="btn btn-sm btn-secondary"
                data-bs-toggle="offcanvas"
                data-bs-target="#filter-slide"
                aria-controls="filter-slide">
          <i class="bx bx-filter me-sm-1"></i>
          @lang("Filter")
        </button>
        <button type="button" class="btn btn-sm btn-danger" wire:click="setDefaultFilter">
          <i class="bx bx-reload me-sm-1"></i>
          @lang("Clear filter")
        </button>
        <button type="button" class="btn btn-sm btn-secondary" wire:click="submitExport">
          <i class="bx bx-export me-sm-1"></i>
          @lang("Export")
        </button>
      </div>
    </div>
    <div class="table-responsive text-nowrap dataTables_wrapper dt-bootstrap5 no-footer">
      <div class="row" style="margin: 0px">
        <div class="col-sm-12 col-md-6">
          <div class="dataTables_length" id="DataTables_Table_0_length">
            <label>
                @lang("Show")
              <select name="DataTables_Table_0_length" aria-controls="DataTables_Table_0" class="form-select" wire:model="req.length" wire:change="filter">
                @foreach ($dataTables_length as $length)
                    <option value="{{$length}}">{{$length}}</option>
                @endforeach
              </select>
              @lang("entries")
            </label>
          </div>
        </div>
        <div class="col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end">
          <div id="DataTables_Table_0_filter" class="dataTables_filter">
            <label>
              @lang("Search") :
              <input type="search" class="form-control" placeholder="" wire:model="req.search" wire:keydown="filter" aria-controls="DataTables_Table_0">
            </label>
          </div>
        </div>
      </div>

      <table class="table">
        <thead>
          <tr>
            <th class="hideInPrint text-center">
                <a href="javascript:;" onclick="CheckAll()">
                    {{__('apps::dashboard.buttons.select_all')}}
                </a>
            </th>
            @include($header_cols)
          </tr>
        </thead>
        <tbody class="table-border-bottom-0" >
          @if(count($data))

            @foreach ($data as $model)
              <tr wire:key="model-{{ $model->id }}">
                <td class="text-center">
                  <div class="form-check">
                    <input
                      class="form-check-input group-checkable"
                      type="checkbox" value="{{$model->id}}"
                      name="ids">
                  </div>
                </td>
                @include($table_row,['model' => $model])
              </tr>
            @endforeach

          @else
            <tr>
              <td colspan="100" class="text-center">
                <div class="alert alert-warning" role="alert">
                  <h6 class="alert-heading mb-1">@lang("No data found")</h6>
                </div>
              </td>
            </tr>
          @endif
        </tbody>
      </table>
      <div class="row" style="margin: 20px 0px">
        <div class="col-lg-12 col-md-6">
          {{ $data->links() }}
        </div>
      </div>
      @if($deleteAllStatus)
      <div class="form-group">
          <button type="submit" id="deleteChecked" class="btn btn-danger btn-sm"
                  onclick="deleteAllChecked('{{ route($mainRoute.'deletes') }}')">
              {{__('apps::dashboard.datatable.delete_all_btn')}}
          </button>
      </div>
      @endif
    </div>
  </div>

  @if($addnewstatus)
    <livewire:create-model :mainroute="$mainRoute" :formpath="$form_path" :model="$emptyModel"/>
  @endif
</div>
@push('styles')
<style>
  .tab-content{
    padding: 0px;
  }
  .th-sortable:hover{
    cursor: pointer;
    background-color: #dddddd7a;
  }
</style>
@endpush
