<div class="row">
    <div class="col-md-12">
        <div class="row">
            <div class="col-md-3 d-md-block">
                <div class="card">
                    <div class="card-body">
                        <div id="external-events" class="external-events">
                            <div class="nav nav-tabs nav-tabs-vertical" id="v-tab" role="tablist"
                                 aria-orientation="vertical">
                                <a class="nav-link active" id="v-general-tab" data-toggle="pill"
                                   href="#v-general" role="tab" aria-controls="v-general"
                                   aria-selected="true">
                                    {{ __('apps::dashboard.homes.form.tabs.general') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-9">


                <div class="card">
                    <div class="card-body">

                        {!! Form::model($model,[
                         'url'=> route('dashboard.pages.store'),
                         'id'=>'form',
                         'role'=>'form',
                         'method'=>'POST',
                         'class'=>'form-horizontal form-row-seperated',
                         'files' => true
                         ])!!}
                        <div class="tab-content tab-content-vertical border p-3" id="v-tabContent"
                             style="    border: none !important;">
                            <div class="tab-pane fade show active" id="v-general" role="tabpanel"
                                 aria-labelledby="v-general-tab">
                                <h6 class="card-title">
                                    {{ __('apps::dashboard.homes.form.tabs.general') }}
                                </h6>

                                @include('apps::dashboard.components.langNavTabs')

                                <div class="tab-content">
                                    @foreach (config('laravellocalization.supportedLocales') as $code => $lang)
                                        <div class="tab-pane fade show {{ ($code == locale()) ? 'active' : '' }}" id="first_{{$code}}" role="tabpanel" aria-labelledby="first_{{$code}}-line-tab">
                                            <div class="form-group">
                                                <label class="col-md-2">
                                                    {{__('page::dashboard.pages.form.title')}}
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="text" name="title[{{$code}}]" class="form-control"
                                                           data-name="title.{{$code}}" {{ (is_rtl($code) == 'rtl') ? 'dir=rtl' : '' }}>
                                                    <div class="help-block"></div>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label class="col-md-2">
                                                    {{__('page::dashboard.pages.form.description')}}
                                                </label>
                                                <div class="col-md-9">
                                                    <textarea name="description[{{$code}}]" rows="8" cols="80"
                                                              class="form-control"
                                                              data-name="description.{{$code}}"></textarea>
                                                    <div class="help-block"></div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="form-group">
                                    <label class="col-md-2">
                                        {{__('page::dashboard.pages.form.status')}}
                                    </label>
                                    <div class="col-md-9">
                                        <input type="checkbox" class="make-switch" id="test" data-size="small"
                                               name="status">
                                        <div class="help-block"></div>
                                    </div>
                                </div>
                            </div>

                        </div>


                        @include('apps::dashboard.layouts._ajax-msg')
                        <button type="submit" id="submit" class="btn btn-primary mr-2">
                            {{__('apps::dashboard.buttons.add')}}
                        </button>
                        {!! Form::close()!!}

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>