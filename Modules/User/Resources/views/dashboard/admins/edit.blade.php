@extends('apps::dashboard.layouts.app', ['breadcrumb' => [
    url(route('dashboard.home')) =>  __('apps::dashboard.index.title'),
    url(route('dashboard.admins.index')) =>  __('user::dashboard.admins.routes.index'),
    '' =>  __('user::dashboard.admins.routes.update'),
]])
@section('title', __('user::dashboard.admins.update.title'))
@section('content')


    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="updateForm" user="form" class="forms-sample" method="post"
                                  enctype="multipart/form-data" action="{{route('dashboard.admins.update',$user->id)}}">
                                @csrf
                                @method('PUT')
                                    <div class="tab-content tab-content-vertical border p-3" id="v-tabContent"
                                         style="    border: none !important;">
                                        <div class="tab-pane fade show active" id="v-general" role="tabpanel"
                                             aria-labelledby="v-general-tab">
                                             
                                            <div class="form-group row">
                                                <label class="col-md-2">
                                                    {{__('user::dashboard.admins.update.form.name')}}
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="text" name="name" class="form-control" data-name="name"
                                                           value="{{ $user->name }}">
                                                    <div class="help-block"></div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-2">
                                                    {{__('user::dashboard.admins.update.form.email')}}
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="email" name="email" class="form-control"
                                                           data-name="email" value="{{ $user->email }}">
                                                    <div class="help-block"></div>
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label class="col-md-2">
                                                    {{__('user::dashboard.admins.update.form.mobile')}}
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="text" name="mobile" class="form-control"
                                                           data-name="mobile" value="{{ $user->mobile }}">
                                                    <div class="help-block"></div>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-md-2">
                                                    {{__('user::dashboard.admins.update.form.password')}}
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="password" name="password" class="form-control"
                                                           data-name="password">
                                                    <div class="help-block"></div>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-md-2">
                                                    {{__('user::dashboard.admins.update.form.confirm_password')}}
                                                </label>
                                                <div class="col-md-9">
                                                    <input type="password" name="confirm_password" class="form-control"
                                                           data-name="confirm_password">
                                                    <div class="help-block"></div>
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-md-2">
                                                    {{__('user::dashboard.admins.update.form.roles')}}
                                                </label>
                                                <div class="col-md-9">
                                                    <div class="mt-checkbox-list">
                                                        @foreach ($roles as $role)
                                                            <label class="mt-checkbox">
                                                                <input type="checkbox" name="roles[]"
                                                                       value="{{$role->id}}" {{ $admin->roles->contains($role->id) ? 'checked=""' : ''}}>
                                                                {{$role->display_name}}
                                                                <span></span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>

                                            @if ($user->trashed())
                                                <div class="form-group row">
                                                    <label class="col-md-2">
                                                        {{__('area::dashboard.countries.update.form.restore')}}
                                                    </label>
                                                    <div class="col-md-9">
                                                        <input type="checkbox" class="make-switch" id="test"
                                                               data-size="small" name="restore">
                                                        <div class="help-block"></div>
                                                    </div>
                                                </div>
                                            @endif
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
@stop
