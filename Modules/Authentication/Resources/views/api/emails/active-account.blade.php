@component('mail::message')

  <h2> <center> @lang("Welcome to") {{setting("app_name.".locale())}} @lang("You are receiving this email to confirm your account")</center> </h2>

  @component('mail::button', [
    'url' => route('frontend.auth.active.account',$code)
  ])

    @lang("Confirm")

  @endcomponent

@endcomponent
