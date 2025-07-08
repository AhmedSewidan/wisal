@component('mail::message')
    <h2>
        <center>
            {{ __('authentication::api.reset.mail.header') }}
        </center>
        <br>
        @lang('Your pin code is') : <span style="color: blue;">{{ $code }}</span>
        <br>
        @lang('Thanks') 🥰
        <br>  
    </h2>
@endcomponent
