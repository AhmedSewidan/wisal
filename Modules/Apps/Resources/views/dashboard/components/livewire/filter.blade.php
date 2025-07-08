<div class="offcanvas offcanvas-end event-sidebar" tabindex="-1" id="filter-slide" aria-labelledby="addEventSidebarLabel">
    <div class="offcanvas-header border-bottom">
        <h6 class="offcanvas-title" id="addEventSidebarLabel">

            <i class="bx bx-filter me-sm-1"></i>
            @lang('Filter')
        </h6>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form id="formFilter">

            @if ($showDateRange)
                @if (request()->from || request()->to)
                @else
                    <div class="mb-3">

                        <label for="bs-rangepicker-range" class="form-label">@lang('Filter with date range')</label>
                        <input type="text" name="date_range" id="bs-rangepicker-range" class="form-control" />
                        <input type="hidden" name="from" id="date-from" class="form-control" />
                        <input type="hidden" name="to" id="date-to" class="form-control" />
                    </div>
                @endif

            @endif
            {!! $slot !!}

            @if ($showStatus || $showDeleted)
                <div class="mb-3">
                    <div class="demo-inline-spacing">
                        @if ($showStatus)
                            <label class="switch switch-success">
                                <input wire:model="req.status" type="checkbox" class="switch-input" checked />
                                <span class="switch-toggle-slider">
                                    <span class="switch-on">
                                        <i class="bx bx-check"></i>
                                    </span>
                                    <span class="switch-off">
                                        <i class="bx bx-x"></i>
                                    </span>
                                </span>
                                <span class="switch-label"> @lang('Status') </span>
                            </label>
                        @endif
                        @if ($showDeleted)
                            <label class="switch switch-danger">
                                <input type="checkbox" class="switch-input" wire:model="req.deleted" />
                                <span class="switch-toggle-slider">
                                    <span class="switch-on">
                                        <i class="bx bx-check"></i>
                                    </span>
                                    <span class="switch-off">
                                        <i class="bx bx-x"></i>
                                    </span>
                                </span>
                                <span class="switch-label"> @lang('Show Deleted') </span>
                            </label>
                        @endif
                    </div>
                </div>
            @endif

            <div class="mb-3 d-flex justify-content-sm-between justify-content-start my-4">
                <div>
                    <button type="submit" class="btn btn-primary btn-cancel me-sm-0 me-1" data-bs-dismiss="offcanvas">
                        @lang('Filter')
                    </button>
                    <button type="reset" wire:click="clearFilter"
                        class="btn btn-label-secondary btn-cancel me-sm-0 me-1" data-bs-dismiss="offcanvas">
                        @lang('Clear Filter')
                    </button>
                </div>
                <div><button class="btn btn-label-danger btn-delete-event d-none">Delete</button></div>
            </div>

        </form>
    </div>
</div>

@push('scripts')
<script>

  var start = moment();
  var end = moment();

  $(document).ready(function() {

    // cb(start,end)
    var bsRangePickerRange = $('#bs-rangepicker-range');

    $('#formFilter').on('submit',function(e) {
      e.preventDefault();
      
      var data = getFormData($(this));
      @if(request()->from)
        data.from = "{{request()->from}}";
      @endif
      @if(request()->to)
        data.to = "{{request()->to}}";
      @endif
      console.log(data);
      
      Livewire.dispatch('submit-filter', {req:data})
    });

    function cb(start, end) { 
    }
    bsRangePickerRange.on('apply.daterangepicker', function(ev, picker) {
      
      if(picker.startDate.isValid() &&  picker.endDate.isValid()){

        $('#reportrange span').html(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format('YYYY-MM-DD'));
        $('#date-from').val(picker.startDate.format('YYYY-MM-DD'));
        $('#date-to').val(picker.endDate.format('YYYY-MM-DD'));
      }
    });

     if (bsRangePickerRange.length) {
            bsRangePickerRange.daterangepicker({
                   ranges: {
                          '@lang("Today")': [moment(), moment()],
                          '@lang("Yesterday")': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                          '@lang("Last 7 Days")': [moment().subtract(6, 'days'), moment()],
                          '@lang("Last 30 Days")': [moment().subtract(29, 'days'), moment()],
                          '@lang("This Month")': [moment().startOf('month'), moment().endOf('month')],
                          '@lang("Last Month")': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                   },
                   opens: isRtl ? 'left' : 'right',
            }, cb(start,end));
     }

});
</script>
@endpush