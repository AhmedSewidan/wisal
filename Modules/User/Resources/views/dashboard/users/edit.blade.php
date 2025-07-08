
@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
     url(route('dashboard.home')) =>  __('apps::dashboard.index.title'),
     route('dashboard.users.index') =>  __('user::dashboard.users.update.title'),
     '' =>  __('Update'),
]])
@section('title', __('Update'))

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            {!! Form::model($model,[
                                 'url'=> route('dashboard.users.update',$model->id),
                                 'id'=>'updateForm',
                                'role'=>'form',
                                'method'=>'PUT',
                                'class'=>'forms-sample',
                                'files' => true
                                ])!!}

                                @include('user::dashboard.users.form')
                                <br>
                                @include('apps::dashboard.layouts._ajax-msg')
                                <button type="submit" id="submit" class="btn btn-primary mr-2">
                                    {{__('apps::dashboard.buttons.edit')}}
                                </button>
                            {!! Form::close()!!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

