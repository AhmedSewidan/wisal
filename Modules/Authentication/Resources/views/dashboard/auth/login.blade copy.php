<!DOCTYPE html>

<html lang="{{ locale() }}" dir="{{ is_rtl() }}"
    lang="{{ locale() }}"
    class="light-style layout-menu-fixed layout-compact"
    dir="{{ is_rtl() }}"
    data-theme="theme-default"
    data-assets-path="/admin/assets/"
    data-template="horizontal-menu-template">

    <x-layout-head/>

<body>


    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
          <div class="authentication-inner py-4">
            <!-- Register -->
            <div class="card">
              <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center">
                  <a href="index.html" class="app-brand-link gap-2">
                    <span class="app-brand-logo demo">
                      <svg
                        width="26px"
                        height="26px"
                        viewBox="0 0 26 26"
                        version="1.1"
                        xmlns="http://www.w3.org/2000/svg"
                        xmlns:xlink="http://www.w3.org/1999/xlink">
                        <title>icon</title>
                        <defs>
                          <linearGradient x1="50%" y1="0%" x2="50%" y2="100%" id="linearGradient-1">
                            <stop stop-color="#5A8DEE" offset="0%"></stop>
                            <stop stop-color="#699AF9" offset="100%"></stop>
                          </linearGradient>
                          <linearGradient x1="0%" y1="0%" x2="100%" y2="100%" id="linearGradient-2">
                            <stop stop-color="#FDAC41" offset="0%"></stop>
                            <stop stop-color="#E38100" offset="100%"></stop>
                          </linearGradient>
                        </defs>
                        <g id="Pages" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                          <g id="Login---V2" transform="translate(-667.000000, -290.000000)">
                            <g id="Login" transform="translate(519.000000, 244.000000)">
                              <g id="Logo" transform="translate(148.000000, 42.000000)">
                                <g id="icon" transform="translate(0.000000, 4.000000)">
                                  <path
                                    d="M13.8863636,4.72727273 C18.9447899,4.72727273 23.0454545,8.82793741 23.0454545,13.8863636 C23.0454545,18.9447899 18.9447899,23.0454545 13.8863636,23.0454545 C8.82793741,23.0454545 4.72727273,18.9447899 4.72727273,13.8863636 C4.72727273,13.5423509 4.74623858,13.2027679 4.78318172,12.8686032 L8.54810407,12.8689442 C8.48567157,13.19852 8.45300462,13.5386269 8.45300462,13.8863636 C8.45300462,16.887125 10.8856023,19.3197227 13.8863636,19.3197227 C16.887125,19.3197227 19.3197227,16.887125 19.3197227,13.8863636 C19.3197227,10.8856023 16.887125,8.45300462 13.8863636,8.45300462 C13.5386269,8.45300462 13.19852,8.48567157 12.8689442,8.54810407 L12.8686032,4.78318172 C13.2027679,4.74623858 13.5423509,4.72727273 13.8863636,4.72727273 Z"
                                    id="Combined-Shape"
                                    fill="#4880EA"></path>
                                  <path
                                    d="M13.5909091,1.77272727 C20.4442608,1.77272727 26,7.19618701 26,13.8863636 C26,20.5765403 20.4442608,26 13.5909091,26 C6.73755742,26 1.18181818,20.5765403 1.18181818,13.8863636 C1.18181818,13.540626 1.19665566,13.1982714 1.22574292,12.8598734 L6.30410592,12.859962 C6.25499466,13.1951893 6.22958398,13.5378796 6.22958398,13.8863636 C6.22958398,17.8551125 9.52536149,21.0724191 13.5909091,21.0724191 C17.6564567,21.0724191 20.9522342,17.8551125 20.9522342,13.8863636 C20.9522342,9.91761479 17.6564567,6.70030817 13.5909091,6.70030817 C13.2336969,6.70030817 12.8824272,6.72514561 12.5388136,6.77314791 L12.5392575,1.81561642 C12.8859498,1.78721495 13.2366963,1.77272727 13.5909091,1.77272727 Z"
                                    id="Combined-Shape2"
                                    fill="url(#linearGradient-1)"></path>
                                  <rect
                                    id="Rectangle"
                                    fill="url(#linearGradient-2)"
                                    x="0"
                                    y="0"
                                    width="7.68181818"
                                    height="7.68181818"></rect>
                                </g>
                              </g>
                            </g>
                          </g>
                        </g>
                      </svg>
                    </span>
                    <span class="app-brand-text demo h3 mb-0 fw-bold">Frest</span>
                  </a>
                </div>
                <!-- /Logo -->
                <h4 class="mb-2">Welcome to Frest! 👋</h4>
                <p class="mb-4">Please sign-in to your account and start the adventure</p>
  
                <form id="formAuthentication" class="mb-3" action="index.html" method="GET">
                  <div class="mb-3">
                    <label for="email" class="form-label">Email or Username</label>
                    <input
                      type="text"
                      class="form-control"
                      id="email"
                      name="email-username"
                      placeholder="Enter your email or username"
                      autofocus />
                  </div>
                  <div class="mb-3 form-password-toggle">
                    <div class="d-flex justify-content-between">
                      <label class="form-label" for="password">Password</label>
                      <a href="auth-forgot-password-basic.html">
                        <small>Forgot Password?</small>
                      </a>
                    </div>
                    <div class="input-group input-group-merge">
                      <input
                        type="password"
                        id="password"
                        class="form-control"
                        name="password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password" />
                      <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                    </div>
                  </div>
                  <div class="mb-3">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="remember-me" />
                      <label class="form-check-label" for="remember-me"> Remember Me </label>
                    </div>
                  </div>
                  <div class="mb-3">
                    <button class="btn btn-primary d-grid w-100" type="submit">Sign in</button>
                  </div>
                </form>
  
                <p class="text-center">
                  <span>New on our platform?</span>
                  <a href="auth-register-basic.html">
                    <span>Create an account</span>
                  </a>
                </p>
  
                <div class="divider my-4">
                  <div class="divider-text">or</div>
                </div>
  
                <div class="d-flex justify-content-center">
                  <a href="javascript:;" class="btn btn-icon btn-label-facebook me-3">
                    <i class="tf-icons bx bxl-facebook"></i>
                  </a>
  
                  <a href="javascript:;" class="btn btn-icon btn-label-google-plus me-3">
                    <i class="tf-icons bx bxl-google-plus"></i>
                  </a>
  
                  <a href="javascript:;" class="btn btn-icon btn-label-twitter">
                    <i class="tf-icons bx bxl-twitter"></i>
                  </a>
                </div>
              </div>
            </div>
            <!-- /Register -->
          </div>
        </div>
      </div>

    <x-layout-scripts/>
</body>
</html>


<!DOCTYPE html>
<html lang="{{ locale() }}" dir="{{ is_rtl() }}">
<head>
    <title>{{__('authentication::dashboard.login.routes.index')}}</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="_token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="/favicon.ico">
    <link href="/dashboard/{{is_rtl()}}/assets/fonts/feather-font/css/iconfont.css" rel="stylesheet"/>
    <link href="/dashboard/{{is_rtl()}}/assets/plugins/perfect-scrollbar/perfect-scrollbar.css"
          rel="stylesheet"/>
    <link href="/dashboard/{{is_rtl()}}/css/app.css" rel="stylesheet"/>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
    <link href="/dashboard/css/style.css" rel="stylesheet"/>
</head>
<body data-base-url="{{url('/')}}" class="{{is_rtl()}}" style="background: #070d19;">

<script src="/dashboard/{{is_rtl()}}/assets/js/spinner.js"></script>

<div class="main-wrapper" id="app">
    <div class="page-wrapper full-page" style="margin-right:0px;background: #070d19;">

        <div class="page-content d-flex align-items-center justify-content-center">

            <div class="row w-100 mx-0 auth-page">
                <div class="col-md-4 col-xl-6 mx-auto">
                    <div class="card">
                        <div class="row">
                            <div class="col-md-12 pl-md-0">
                                <div class="auth-form-wrapper px-4 py-5">
                                    <a href="#" class="noble-ui-logo d-block mb-2">
                                        <span></span></a>
                                    {!! Form::open([
                                                       'url'=> route('dashboard.login'),
                                                       'id'=>'form',
                                                       'role'=>'form',
                                                       'method'=>'POST',
                                                       'class'=>'login-form forms-sample',
                                                       ])!!}

                                    {!! field('dashboard_login')->text('email',__('authentication::dashboard.login.form.email')) !!}
                                    {!! field('dashboard_login')->password('password',__('authentication::dashboard.login.form.password')) !!}

                                    <div class="form-check form-check-flat form-check-primary">
                                        <label class="form-check-label">
                                            <input type="checkbox" class="form-check-input" name="remember">
                                            {{__('authentication::dashboard.login.form.remember_me')}}
                                        </label>
                                    </div>
                                    <div class="mt-3">
                                        <button type="submit" id="submit" class="btn btn-primary mr-2 mb-2 mb-md-0">
                                            {{ __('authentication::dashboard.login.form.btn.login')}}
                                        </button>
                                    </div>

                                    {!! Form::close()!!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="text-muted text-center text-md-left">
                        <i class="mb-1 text-primary ml-1 icon-small" data-feather="heart"></i> 
                        Copyright © {{Carbon\Carbon::now()->year}} 
                        <a href="#" target="_blank">Aldaheh suportd with IO</a> . All rights reserved
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>

<script src="/dashboard/{{is_rtl()}}/js/app.js"></script>
<script src="/dashboard/{{is_rtl()}}/assets/plugins/feather-icons/feather.min.js"></script>
<script src="/dashboard/{{is_rtl()}}/assets/js/template.js"></script>
@include('apps::dashboard.layouts.scripts')

</body>
</html>