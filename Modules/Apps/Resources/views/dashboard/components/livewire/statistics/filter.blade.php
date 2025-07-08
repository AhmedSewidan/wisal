<div class="col-xl-7 mb-4 d-flex align-items-center gap-2 gap-lg-3">
    <div>@lang('Filter with date range') :</div>
    <div class="page-heading d-flex text-dark fw-bold fs-3 my-0" style="position: relative">
        <h4 style="position:absolute; bottom: 37px;"></h4>
        <div wire:ignore id="date_picker" data-kt-daterangepicker="true" data-kt-menu-trigger="false"
            data-kt-daterangepicker-opens="{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"
            class="btn btn-sm btn-light d-flex align-items-center px-4">
            <div class="text-gray-600 fw-bold">Loading date range...</div>
            <i class="bx bx-calendar"></i>
        </div>
    </div>
    <div class="btn btn-light btn-sm clear-filter" wire:click="clearFilter" style="">
        <span wire:loading.remove wire:target="clearFilter">
            @lang('Clear Filter')
        </span>
        <span wire:loading wire:target="clearFilter">
            <div class="spinner-grow" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </span>
    </div>
    <span class="fixed-spinner" wire:loading wire:target="changeDateRange, clearFilter">
        <div class="spinner-border fixed-loader" role="status">
            <span class="sr-only"></span>
        </div>
    </span>
    @push('style')
        <style>
            .clear-filter {
                min-width: 103px;
                min-height: 39px;
            }

            .spinner-grow {
                width: 14px;
                height: 14px;
                margin-top: 4px;
            }

            .fixed-loader {
                width: 42px;
                height: 42px;
                border-width: 6px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
                animation: spinner-border 0.9s linear infinite;
            }
            .spinner-grow{
                animation: spinner-grow 0.9s linear infinite;
            }
            .fixed-spinner {
                position: fixed;
                left: 42%;
                top: 50%;
                z-index: 1000;
            }

        </style>
    @endpush
    @push('scripts')
        <script>
            $(document).ready(function() {
                var start = moment().startOf('month');
                var end = moment();

                const bsRangePickerRange = $('#date_picker');

                bsRangePickerRange.daterangepicker({
                    opens: bsRangePickerRange.data('kt-daterangepicker-opens'), // Set the direction dynamically
                    ranges: {
                        '@lang('Today')': [moment(), moment()],
                        '@lang('Yesterday')': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                        '@lang('Last 7 Days')': [moment().subtract(6, 'days'), moment()],
                        '@lang('Last 30 Days')': [moment().subtract(29, 'days'), moment()],
                        '@lang('This Month')': [moment().startOf('month'), moment().endOf('month')],
                        '@lang('Last Month')': [moment().subtract(1, 'month').startOf('month'), moment().subtract(
                            1, 'month').endOf('month')]
                    },
                    startDate: start,
                    endDate: end,
                }, function(start, end) {
                    // Update the div content with the selected date range in the desired format
                    bsRangePickerRange.find('.text-gray-600.fw-bold').text(
                        start.format('D MMM YYYY') + ' - ' + end.format('D MMM YYYY')
                    );
                });

                bsRangePickerRange.find('.text-gray-600.fw-bold').text(
                    start.format('D MMM YYYY') + ' - ' + end.format('D MMM YYYY')
                );

                bsRangePickerRange.on('apply.daterangepicker', function(ev, picker) {
                    var from = picker.startDate.format('YYYY-MM-DD');
                    var to = picker.endDate.format('YYYY-MM-DD');

                    @this.changeDateRange({
                        from: from,
                        to: to
                    });

                    bsRangePickerRange.find('.text-gray-600.fw-bold').text(
                        picker.startDate.format('D MMM YYYY') + ' - ' + picker.endDate.format('D MMM YYYY')
                    );
                });

                Livewire.on('clear-filter', () => {
                    bsRangePickerRange.data('daterangepicker').setStartDate(start);
                    bsRangePickerRange.data('daterangepicker').setEndDate(end);

                    bsRangePickerRange.find('.text-gray-600.fw-bold').text(
                        start.format('D MMM YYYY') + ' - ' + end.format('D MMM YYYY')
                    );
                });
            });
        </script>
    @endpush
</div>
