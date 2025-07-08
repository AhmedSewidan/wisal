
<div class="form-group row">
    <label class="col-md-12">
        {{__('user::dashboard.admins.create.form.email')}}
    </label>
    <div class="col-md-12">
        <input type="email" name="email" class="form-control" data-name="email">
        <div class="help-block"></div>
    </div>
</div>
<div class="form-group row">
    <label class="col-md-12">
        {{__('user::dashboard.admins.create.form.mobile')}}
    </label>
    <div class="col-md-12">
        <input type="text" name="mobile" class="form-control"
               data-name="mobile">
        <div class="help-block"></div>
    </div>
</div>

<div class="form-group row">
    <label class="col-md-12">
        {{__('user::dashboard.admins.create.form.password')}}
    </label>
    <div class="col-md-12">
        <input type="password" name="password" class="form-control"
               data-name="password">
        <div class="help-block"></div>
    </div>
</div>

<div class="form-group row">
    <label class="col-md-12">
        {{__('user::dashboard.admins.create.form.confirm_password')}}
    </label>
    <div class="col-md-12">
        <input type="password" name="confirm_password" class="form-control"
               data-name="confirm_password">
        <div class="help-block"></div>
    </div>
</div>

{{--                                    {!! field()->file('image', __('user::dashboard.admin.form.image')) !!}--}}

@if(isset($withoutRoles) && $withoutRoles)
@else
<div class="form-group row">
    <label class="col-md-12">
        {{__('user::dashboard.admins.create.form.roles')}}
    </label>
    <div class="col-md-12">
        <div class="mt-checkbox-list">
            @foreach ($roles as $role)
                <label class="mt-checkbox">
                    <input type="checkbox" name="roles[]" value="{{$role->id}}">
                    {{$role->display_name}}
                    <span></span>
                </label>
            @endforeach
        </div>
    </div>
</div>
@endif