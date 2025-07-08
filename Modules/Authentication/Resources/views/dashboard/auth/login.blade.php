<!DOCTYPE html>

<html lang="{{ locale() }}" dir="{{ is_rtl() }}"
    lang="{{ locale() }}"
    class="light-style layout-menu-fixed layout-compact"
    dir="{{ is_rtl() }}"
    data-theme="theme-default"
    data-assets-path="/admin/assets/"
    data-template="horizontal-menu-template">

    <x-layout-head/>
    <link rel="stylesheet" href="/admin/assets/vendor/css/pages/page-auth.css" />

<body>


    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
          <div class="authentication-inner py-4">
            <!-- Register -->
            <div class="card">
              <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center">
                  <a  class="app-brand-link gap-2">
                    <img style="max-width: 260px;" src="{{asset(setting('logo') ?? 'front/Logo.png')}}">
                  </a>
                </div>
  
                {!! Form::open([
                    'url'=> route('dashboard.login.post'),
                    'id'=>'form',
                    'role'=>'form',
                    'method'=>'POST',
                    'class'=>'mb-3',
                    ])!!}

                    {!! field('dashboard_login')->text('email',__('authentication::dashboard.login.form.email')) !!}

                  <div class="mb-3 form-password-toggle">
                    <div class="d-flex justify-content-between">
                      <label class="form-label" for="password">@lang('authentication::dashboard.login.form.password')</label>
                    </div>
                    <div class="input-group input-group-merge">
                      <input
                        type="password"
                        id="password"
                        class="form-control"
                        name="password"
                        data-name="password"
                        autocomplete="off"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        aria-describedby="password" />
                      <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                      <span class="help-block" style=""></span>
                    </div>
                  </div>
                  <div class="mb-3">
                    <div class="form-check">
                      <input  name="remember" class="form-check-input" type="checkbox" id="remember-me" />
                      <label class="form-check-label" for="remember-me"> 
                        {{__('authentication::dashboard.login.form.remember_me')}}
                        </label>
                    </div>
                  </div>
                  <div class="mb-3">
                    <button class="btn btn-primary d-grid w-100" id="submit" type="submit">
                        <x-btn-spinner :title="__('authentication::dashboard.login.form.btn.login')"/>
                    </button>
                  </div>
                  {!! Form::close()!!}
  
                </div>
              </div>
            </div>
            <!-- /Register -->
          </div>
        </div>
      </div>

    <x-layout-scripts/>
    <script src="/admin/assets/js/pages-auth.js"></script>
</body>
</html>