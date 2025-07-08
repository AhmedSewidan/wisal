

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
                            <form id="form" role="form" class="forms-sample" method="post"
                                  enctype="multipart/form-data" action="{{route('dashboard.roles.store')}}">
                                @csrf
                                <div class="tab-content tab-content-vertical border p-3" id="v-tabContent"
                                     style="    border: none !important;">
                                    <div class="tab-pane fade show active" id="v-general" role="tabpanel"
                                         aria-labelledby="v-general-tab">
                                        <h6 class="card-title">
                                            {{ __('apps::dashboard.homes.form.tabs.general') }}
                                        </h6>
                                        
                                        <div class="form-group">
                                            <label class="col-md-12">
                                                {{ __('authorization::dashboard.roles.form.permissions') }}
                                                    
                                                <div class="card-header text-center">
                                                    <label class="mt-checkbox" >
                                                        <input type="checkbox" class="permission-group-all">
                                                        <strong>
                                                            {{__('apps::dashboard.buttons.select_all')}}
                                                        </strong>
                                                        <span></span>
                                                    </label>
                                                </div>
                                            </label>
                                            <div class="col-md-12">
                                                <div class="row mt-checkbox-list">
                                                    @foreach ($permissions->groupBy('category') as $key => $perm)

                                                    @php $classKey = $loop->index; @endphp
                                                    <div class="col-lg-4">
                                                        <div class="grid-margin stretch-card">
                                                            <div class="card">
                                                                <div class="card-header text-center">
                                                                    <label class="mt-checkbox" >
                                                                        <input type="checkbox" class="children permission-group" value="{{$classKey}}">
                                                                        <strong>{{$key}}</strong>
                                                                        <span></span>
                                                                    </label>
                                                                </div>
                                                                <div class="card-body d-flex flex-column align-items-center p-1">
                                                                    <ul class="row" style="list-style-type:none">
                                                                        @foreach($perm as $permission)
                                                                        
                                                                            <li style="list-style-type:none">
                                                                                <label class="mt-checkbox" style="margin: 0px 10px;">
                                                                                    <input type="checkbox" class="children child{{$classKey}}"
                                                                                        name="permission[]"
                                                                                        value="{{$permission->id}}">
                                                                                    {{ $permission->display_name }}
                                                                                    <span></span>
                                                                                </label>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        @foreach (config('translatable.locales') as $code)
                                            <div class="form-group">
                                                <label class="col-md-2">
                                                    {{__('authorization::dashboard.roles.form.key')}} - {{ $code }}
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="text" name="display_name[{{$code}}]"
                                                           placeholder="users" class="form-control"
                                                           data-name="display_name.{{$code}}">
                                                    <div class="help-block"></div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                @include('apps::dashboard.layouts._ajax-msg')
                                <button type="submit" id="submit" class="btn btn-primary mr-2">
                                    {{__('apps::dashboard.buttons.edit')}}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>