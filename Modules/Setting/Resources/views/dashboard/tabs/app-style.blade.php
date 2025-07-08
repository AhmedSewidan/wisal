<div class="tab-pane" id="app-style" role="tabpanel"
     aria-labelledby="app-style-tab">
    <div class="form-body">
        <h6 class="card-title">
            @lang("App style")
        </h6>
        <div class="col-md-10">
            @inject('styleattrs','Modules\Apps\Entities\StyleAttr')
            @foreach($styleattrs->get() as $attr)
                <div class="form-group row " id="app_styles[{{$attr->var_name}}]_wrap">
                    <label for="app_styles[{{$attr->var_name}}]" class="col-md-2" style="white-space: normal;">{{$attr->label}}</label>
        
                    <div class="col-md-9" style="">
                        <input 
                            placeholder="{{$attr->label}}" 
                            class="form-control" 
                            data-name="app_styles[{{$attr->var_name}}]" 
                            id="app_styles[{{$attr->var_name}}]" 
                            name="app_styles[{{$attr->var_name}}]" 
                            type="{{$attr->type}}" 
                            value="{{Setting::get("app_styles.$attr->var_name")}}"
                        >
                        <span class="help-block" style=""></span>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>
