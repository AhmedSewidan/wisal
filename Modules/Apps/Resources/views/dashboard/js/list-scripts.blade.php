
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
<script>
    // DELETE ROW FROM DATATABLE
    function deleteRow(url,id=null,isclass = false)
    {
        var _token  = $('input[name=_token]').val();

        bootbox.confirm({
            message: '{{__('apps::dashboard.messages.delete')}}',
            buttons: {
                confirm: {
                    label: '{{__('apps::dashboard.buttons.yes')}}',
                    className: 'btn-success'
                },
                cancel: {
                    label: '{{__('apps::dashboard.buttons.no')}}',
                    className: 'btn-danger'
                }
            },

            callback: function (result) {
                if(result){

                    $.ajax({
                        method  : 'DELETE',
                        url     : url,
                        data    : {
                            _token  : _token
                        },
                        success: function(msg) {
                            toastr["success"](msg[1]);
                            $('#dataTable').DataTable().ajax.reload();
                            // $('.dataTable').DataTable().ajax.reload();
                            
                            successDelete();
                            if(id){
                                if(isclass){

                                    $('.'+id).remove();
                                }else{

                                    $('#'+id).remove();
                                }
                            }
                        },
                        error: function( msg ) {
                            toastr["error"](msg[1]);
                            $('#dataTable').DataTable().ajax.reload();
                        }
                    });

                }
            }
        });
    }

    // DELETE ROW FROM DATATABLE
   
    function deleteAllChecked(url)
    {
        var someObj = {};
        someObj.fruitsGranted = [];

        $("input:checkbox").each(function(){
            var $this = $(this);

            if($this.is(":checked")){
                someObj.fruitsGranted.push($this.attr("value"));
            }
        });

        var ids = someObj.fruitsGranted;

        if(!ids.length){
            bootbox.confirm({
                message: 'حدد اعناصر التي تود حذفها اولا',
                buttons: {
                    confirm: {
                        label: '{{__('apps::dashboard.buttons.yes')}}',
                        className: 'btn-success'
                    },
                },

                callback: function (result) {
                    if(result){

                    }
                }
            });
        }else{

            bootbox.confirm({
                message: '{{__('apps::dashboard.messages.delete_all')}}',
                buttons: {
                    confirm: {
                        label: '{{__('apps::dashboard.buttons.yes')}}',
                        className: 'btn-success'
                    },
                    cancel: {
                        label: '{{__('apps::dashboard.buttons.no')}}',
                        className: 'btn-danger'
                    }
                },

                callback: function (result) {
                    if(result){

                        $.ajax({
                            type    : "GET",
                            url     : url,
                            data    : {
                                ids     : ids,
                            },
                            success: function(msg) {

                                if (msg[0] == true){
                                    toastr["success"](msg[1]);
                                    $('#dataTable').DataTable().ajax.reload();
                                }
                                else{
                                    toastr["error"](msg[1]);
                                }

                            },
                            error: function( msg ) {
                                toastr["error"](msg[1]);
                                $('#dataTable').DataTable().ajax.reload();
                            }
                        });

                    }
                }
            });
        }
    }
</script>