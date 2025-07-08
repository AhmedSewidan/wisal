@extends('apps::dashboard.layouts.app', ['breadcrumb' => [
     route('dashboard.home') =>  __('apps::dashboard.index.title'),
     route('dashboard.countries.index') =>  __('area::dashboard.countries.routes.index'),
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
                                 'url'=> route('dashboard.countries.update',$model->id),
                                 'id'=>'updateForm',
                                'role'=>'form',
                                'method'=>'PUT',
                                'class'=>'forms-sample',
                                'files' => true
                                ])!!}
                            
                                @include('area::dashboard.countries.form')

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