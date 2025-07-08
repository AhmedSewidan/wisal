@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
url(route('dashboard.home')) => __('apps::dashboard.index.title'),
'' => __('user::dashboard.clients.routes.notifications'),
]])
@section('title', __('user::dashboard.clients.routes.notifications'))
@section('content')
    <div class="page-content-wrapper">
        <div class="row mt-4">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-header">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-gift"></i>
                                {{__('user::dashboard.clients.routes.notifications')}}
                            </div>
                            <div class="tools">
                                <a href="javascript:;" class="collapse" data-original-title="" title=""> </a>
                            </div>
                        </div>
                    </div>
                    {!! Form::open([
                    'url'=> route('dashboard.clients.notification.send'),
                    'id'=>'updateForm',
                    'role'=>'form',
                    'method'=>'POST',
                    'class'=>'form-horizontal form-row-seperated',
                    'files' => true
                    ])!!}
                    <div class="card-body">
                        <div class="col-md-12">

                            @if(request()->has('clients'))
                                <input type="hidden" name="clients" value="{{request('clients')}}"/>
                            @else

                                @inject('clients','Modules\User\Entities\Client')

                                {!! field()->multiSelect('clients',
                                __('user::dashboard.clients.notifications.name')
                                , $clients->pluck('name','id')->toArray(),
                                request('clients')?(array)request('clients'): null,['data-placeholder' => __('user::dashboard.clients.notifications.all_students')]) !!}
                            @endif

                            {!! field()->text('title', __('user::dashboard.clients.notifications.title'))
                            !!}
                            {!! field()->textarea('body', __('user::dashboard.clients.notifications.body'))
                            !!}
                            {{-- {!! field()->file('image',
                            __('catalog::dashboard.notifications.form.image'))
                            !!}--}}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-actions">
                    @include('apps::dashboard.layouts._ajax-msg')
                    <div class="form-group">
                        <button type="submit" id="submit" class="btn  btn-success m-3">
                            {{__('apps::dashboard.buttons.send')}}
                        </button>
                        <a href="{{url(route('dashboard.clients.index')) }}" class="btn btn-danger">
                            {{__('apps::dashboard.buttons.back')}}
                        </a>
                    </div>
                </div>
            </div>

        </div>

        {!! Form::close()!!}
    </div>
@stop