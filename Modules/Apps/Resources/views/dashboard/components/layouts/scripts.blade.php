<script src="/admin/assets/vendor/libs/jquery/jquery.js"></script>
<script src="/admin/assets/vendor/libs/popper/popper.js"></script>
<script src="/admin/assets/vendor/js/bootstrap.js"></script>
<script src="/admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
<script src="/admin/assets/vendor/libs/hammer/hammer.js"></script>
<script src="/admin/assets/vendor/libs/i18n/i18n.js"></script>
<script src="/admin/assets/vendor/libs/typeahead-js/typeahead.js"></script>
<script src="/admin/assets/vendor/js/menu.js"></script>


<script src="/admin/assets/vendor/libs/moment/moment.js"></script>
<script src="/admin/assets/vendor/libs/flatpickr/flatpickr.js"></script>
<script src="/admin/assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.js"></script>
<script src="/admin/assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js"></script>
<script src="/admin/assets/vendor/libs/jquery-timepicker/jquery-timepicker.js"></script>
<script src="/admin/assets/vendor/libs/pickr/pickr.js"></script>

<!-- endbuild -->

<!-- Vendors JS -->
<script src="/admin/assets/vendor/libs/apex-charts/apexcharts.js"></script>
<script src="/admin/assets/vendor/libs/@form-validation/umd/bundle/popular.min.js"></script>
<script src="/admin/assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js"></script>
<script src="/admin/assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js"></script>

<script src="{{ asset('SewidanField/plugins/ck-editor-5/js/ckeditor.js') }}"></script>
<script src="{{ asset('SewidanField/plugins/ck-editor-5/js/ckEditorScripts.js') }}"></script>
<script src="/admin/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>

<script src="/admin/assets/vendor/libs/toastr/toastr.js"></script>

@stack('script_plugins')
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/4.9.5/tinymce.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
<script src="/admin/assets/vendor/libs/select2/select2.js"></script>
<script>
    toastr.options = {
        maxOpened: 1,
        autoDismiss: true,
        closeButton: true,
        debug: false,
        newestOnTop: true,
        progressBar: true,
        positionClass: 'toast-top-left',
        preventDuplicates: true,
        onclick: null,
        rtl: true
    };
</script>
<!-- Main JS -->
<script src="/admin/assets/js/actions.js"></script>
<script src="/admin/assets/js/main.js"></script>


<!-- Page JS -->
<script src="/admin/assets/js/cards-advance.js"></script>
<script src="/admin/assets/js/forms-selects.js"></script>
@livewireScripts


<script>
    // DELETE ROW FROM DATATABLE
    function deleteRow(url, id = null, isclass = false) {
        var _token = "{{ csrf_token() }}";
        bootbox.confirm({
            message: '{{ __('apps::dashboard.messages.delete') }}',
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
                        method: 'DELETE',
                        url: url,
                        data: {
                            _token: _token
                        },
                        success: function(msg) {
                            toastr.success(msg[1]);
                            Livewire.dispatch('refresh-page');
                            refreshDatatable();

                        },
                        error: function(msg) {
                            toastr.error(msg[1]);
                            Livewire.dispatch('refresh-page');
                            refreshDatatable();
                        }
                    });

                }
            }
        });
    }
    // DELETE ROW FROM DATATABLE
    function deleteAllChecked(url) {
        var someObj = {};
        someObj.fruitsGranted = [];

        $("input:checkbox").each(function() {
            var $this = $(this);

            if ($this.is(":checked")) {
                someObj.fruitsGranted.push($this.attr("value"));
            }
        });

        var ids = someObj.fruitsGranted;

        if (!ids.length) {
            bootbox.confirm({
                message: 'حدد اعناصر التي تود حذفها اولا',
                buttons: {
                    confirm: {
                        label: '{{ __('apps::dashboard.buttons.yes') }}',
                        className: 'btn-success'
                    },
                },

                callback: function(result) {
                    if (result) {

                    }
                }
            });
        } else {

            bootbox.confirm({
                message: '{{ __('apps::dashboard.messages.delete_all') }}',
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
                            type: "GET",
                            url: url,
                            data: {
                                ids: ids,
                            },
                            success: function(msg) {

                                if (msg[0] == true) {
                                    toastr.success(msg[1]);
                                    Livewire.dispatch('refresh-page')
                                } else {
                                    toastr.error(msg[1]);
                                }

                            },
                            error: function(msg) {
                                toastr.error(msg[1]);
                                Livewire.dispatch('refresh-page')
                            }
                        });

                    }
                }
            });
        }
    }
</script>
@stack('scripts')
{{-- <script src="/admin/assets/js/tables-datatables-basic.js"></script> --}}
