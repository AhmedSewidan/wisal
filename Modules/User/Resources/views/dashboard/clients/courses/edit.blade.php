@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
route('dashboard.home') => __('apps::dashboard.index.title'),
route('dashboard.clients.index') => __('user::dashboard.clients.routes.index'),
'' => __('user::dashboard.clients.routes.update') ,
]])@section('title', __('user::dashboard.clients.routes.update'))
@push('style')
    <style>
        .card{
            margin-top: 15px;
        }
    </style>
@endpush
@section('content')
<div class="page-content-wrapper">
    <div class="page-content">
        <h1 class="page-title"></h1>
        <div class="row">
            <div class="col-md-12">

                {!! Form::open([
                    'url'=> route('dashboard.courses.update.assign.course',[$student->id,$clientCourse->course_id]),
                    'id'=>'form',
                    'role'=>'form',
                    'method'=>'POST',
                    'class'=>'form-horizontal form-row-seperated',
                    'files' => true
                    ])!!}

                    <div id="course_content" style="display:{{$clientCourse->all_content ? 'none':'block'}}">
                        @include("user::dashboard.clients.courses.form",['clientCourse' => $clientCourse, 'student' => $student])
                    </div>

                    <div class="col-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                                {!! field()->checkBox('without_chapters',__('Show all course content'),null,[
                                    'class' => 'js-switch',
                                    $clientCourse->all_content ? 'checked' : '' => '',
                                    'onchange' => 'toggleCourseContent()',
                                    ]) !!}

                                <div class="col-md-12">
                                    <div class="form-actions">
                                        @include('apps::dashboard.layouts._ajax-msg')
                                        <div class="form-group">
                                            <button type="submit" id="submit" class="btn btn-success mx-2">
                                                {{__('apps::dashboard.buttons.edit')}}
                                            </button>
                                            <a href="{{url(route('dashboard.clients.show',$student->id)) }}" class="btn btn-danger">
                                                {{__('apps::dashboard.buttons.back')}}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                {!! Form::close()!!}
            </div>

        </div>
    </div>
</div>
@stop

@push('scripts')
    @include("user::dashboard.clients.courses.scripts")
@endpush