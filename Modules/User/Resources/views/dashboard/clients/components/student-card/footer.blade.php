
        @can('reset_client_device')
            <a href="javascript:;"  onclick="resetDevice('{{route('dashboard.clients.device.reset',$student->id)}}')"  class="btn btn-warning btn-xs student_card_btn" title="@lang("Reset Device")">
                <i class="fa fa-trash"></i> @lang("Reset Device")
            </a>
        @endcan
        @can('send_notifications')
            <a href="{{route('dashboard.clients.notification.view')}}?clients={{$student->id}}"  class="btn btn-primary btn-xs student_card_btn" title="send notification">
                <i class="fa fa-bell"></i>
            </a>
        @endcan
        @can('show_clients')
            <a href="{{route('dashboard.clients.show',$student->id)}}"  class="btn btn-warning btn-xs student_card_btn" title="Show">
                <i class="fa fa-eye"></i>
            </a>
        @endcan
        @can('edit_clients')
            <a href="{{route('dashboard.clients.edit',$student->id)}}" class="btn btn-success btn-xs student_card_btn" title="Edit">
                <i class="fa fa-edit"></i>
            </a>
        @endcan
        
        <br>
        @php 
            $last_login = optional($student->last_token)->last_used;
        @endphp
        <p class="card-text">
            <small class="text-muted">
                @lang("Last Used")
                @if ($last_login)
                    {!! $last_login->label .' '.$last_login->time . ' <span class="text-primary">('.$student->last_token->os.') </span>'!!}
                @else
                    <i class="fa fa-circle text-red" style="color: red"></i> @lang("Not Registerd")
                @endif
            </small>
        </p>
    </div>
</div>