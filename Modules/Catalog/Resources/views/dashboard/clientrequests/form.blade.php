@inject("users","Modules\User\Entities\User")

@php
    $statusClass = \Modules\Catalog\Enums\ClientRequestStatus::class;
    $cases = $statusClass::cases();
    $statusOptions = [];
    
    foreach ($cases as $case) {
        $label = $statusClass::label($case);
        $statusOptions[$case->value] = $label;
    }

    // $canUpdate = $statusClass::canUpdateMeeting($model->status);
@endphp

{{-- <div class="col-12 col-md-12 form-group text-center">
    <span class="text-danger">
        {{ $canUpdate ? '' : __("You can't update this request now !") }}
    </span>
</div> --}}

{!! field()->text('meeting_url', __('Meeting url')) !!}

<div class="row">
    <div class="col-md-6">
        {!! field()->date(
            'meeting_date', 
            __('Meeting date'),
            $model?->meeting_date ? \Carbon\Carbon::parse($model->meeting_date)->format('Y-m-d') : null
            ) !!}
    </div>
    <div class="col-md-6">
        {!! field()->time(
            'meeting_time', 
            __('Meeting time'),
            $model?->meeting_date ? \Carbon\Carbon::parse($model->meeting_date)->format('H:i') : null
            ) !!}
    </div>
</div>
<div class="row">
    <div class="col-md-6">
        {!! field()->select(
            'user_id',
            __('Meeting admin'),
            $users->pluck('name','id')->toArray()
        ) !!}
    </div>
    <div class="col-md-6">
        {!! field()->select(
            'status',
            __('Request status'),
            $statusOptions,
            $model?->status?->value ?? null
        ) !!}
    </div>
</div>


@push('scripts')
    {{-- <script>
        $(document).ready(function(){
            var meetingUrl = $('#meeting_url');
            var meetingDate = $('#meeting_date');
            var meetingAdmin = $('#admin_multiselect_div');
            var usernameDiv = $('#username_div');
            const canUpdate = @json($canUpdate);
            
            function inputsReadOnly()
            {
                meetingUrl.attr('readonly', true);
                meetingDate.attr('readonly', true);
                meetingAdmin.toggle();
                usernameDiv.toggle();
            }

            if(!canUpdate){
                inputsReadOnly();
            } 
        });

    </script> --}}
@endpush