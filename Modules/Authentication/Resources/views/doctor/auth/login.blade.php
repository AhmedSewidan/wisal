<!DOCTYPE html>
<html lang="{{ locale() }}" dir="{{ is_rtl() }}">
<head>
    <title>{{__('authentication::dashboard.login.routes.index')}}</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="_token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('/favicon.ico') }}">
    <link href="{{ asset('dashboard/'.is_rtl().'/assets/fonts/feather-font/css/iconfont.css') }}" rel="stylesheet"/>
    <link href="{{ asset('dashboard/'.is_rtl().'/assets/plugins/perfect-scrollbar/perfect-scrollbar.css') }}"
          rel="stylesheet"/>
    <link href="{{ asset('dashboard/'.is_rtl().'/css/app.css') }}" rel="stylesheet"/>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <link href="{{ asset('dashboard/css/style.css') }}" rel="stylesheet"/>
</head>
<body data-base-url="{{url('/')}}" class="{{is_rtl()}}" style="background: #070d19;">

<script src="{{ asset('dashboard/'.is_rtl().'/assets/js/spinner.js') }}"></script>

<div class="main-wrapper" id="app">
    <div class="page-wrapper full-page" style="margin-right:0px;background: #070d19;">

        <div class="page-content d-flex align-items-center justify-content-center">

            <div class="row w-100 mx-0 auth-page">
                <div class="col-md-4 col-xl-6 mx-auto">
                    <div class="card">
                        <div class="row">
                            <div class="col-md-12 pl-md-0">
                                <div class="auth-form-wrapper px-4 py-5">
                                    <a href="#" class="noble-ui-logo d-block mb-2">{{substr(env('APP_NAME'), 0, 3)}}
                                        <span>{{substr(env('APP_NAME'), 3)}}</span></a>
                                    {!! Form::open([
                                                       'url'=> route('doctor.login'),
                                                       'id'=>'form',
                                                       'role'=>'form',
                                                       'method'=>'POST',
                                                       'class'=>'login-form forms-sample',
                                                       ])!!}

                                    {!! field()->text('email',__('authentication::dashboard.login.form.email')) !!}
                                    {!! field()->password('password',__('authentication::dashboard.login.form.password')) !!}

                                    <div class="form-check form-check-flat form-check-primary">
                                        <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" name="remember">
                                            {{__('authentication::dashboard.login.form.remember_me')}}
                                        </label>
                                    </div>
                                    <div class="mt-3">
                                        <button type="submit" id="submit" class="btn btn-primary mr-2 mb-2 mb-md-0">
                                            {{ __('authentication::dashboard.login.form.btn.login') }}
                                        </button>
                                    </div>

                                    {!! Form::close()!!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted font-weight-normal mb-4 text-center">

                        {{ __('apps::dashboard._layout.footer.copy_rights') }} &copy;
                        {{date('Y')}}
                        <a href="https://www.mostafa-sewidan.com" class="noble-ui-logo mb-2">Mostafa<span>Sewidan</span></a>.
                        All rights reserved
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="{{ asset('dashboard/'.is_rtl().'/js/app.js') }}"></script>
<script src="{{ asset('dashboard/'.is_rtl().'/assets/plugins/feather-icons/feather.min.js') }}"></script>
<script src="{{ asset('dashboard/'.is_rtl().'/assets/js/template.js') }}"></script>
@include('apps::dashboard.layouts.scripts')

</body>
</html>