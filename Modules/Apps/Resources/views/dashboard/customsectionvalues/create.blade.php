<div class="row">
    <div class="col-md-12">
        <div class="row">
          
            <div class="col-12 col-md-12">
                <div class="tab-content tab-content-vertical border p-3" id="v-tabContent"
                     style="    border: none !important;">
                    <div class="tab-pane fade show active" id="v-general" role="tabpanel"
                         aria-labelledby="v-general-tab">
                        <div class="card">
                            <div class="card-body">
                                {!! Form::model($model,[
                                    'url'=> route('dashboard.customsectionvalues.store'),
                                    'id'=>'form',
                                    'role'=>'form',
                                    'method'=>'POST',
                                    'class'=>'forms-sample',
                                    'files' => true
                                    ])!!}

                                @include('apps::dashboard.customsectionvalues.form')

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
    </div>
</div>