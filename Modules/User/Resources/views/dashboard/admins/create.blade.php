
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="form" role="form" class="forms-sample" method="post"
                                  enctype="multipart/form-data" action="{{route('dashboard.admins.store')}}">
                                @csrf
                                <div class="tab-content tab-content-vertical border p-3" id="v-tabContent"
                                     style="    border: none !important;">
                                    <div class="tab-pane fade show active" id="v-general" role="tabpanel"
                                         aria-labelledby="v-general-tab">
                                         <div class="form-group row">
                                            <label class="col-md-2">
                                                {{__('user::dashboard.admins.create.form.name')}}
                                            </label>
                                            <div class="col-md-9">
                                                <input type="text" name="name" class="form-control" data-name="name">
                                                <div class="help-block"></div>
                                            </div>
                                        </div>
                                        @include('user::dashboard.admins.create-fields')
                                    </div>
                                </div>

                                @include('apps::dashboard.layouts._ajax-msg')
                                <button type="submit" id="submit" class="btn btn-primary mr-2">
                                    {{__('apps::dashboard.buttons.add')}}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>