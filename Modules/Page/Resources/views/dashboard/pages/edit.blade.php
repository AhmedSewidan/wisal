@extends('apps::dashboard.layouts.app', ['breadcrumb' => [
     url(route('dashboard.home')) =>  __('apps::dashboard.index.title'),
     url(route('dashboard.pages.index')) =>  __('page::dashboard.pages.routes.index'),
     '' =>  __('page::dashboard.pages.routes.update'),
]])
@section('title', __('page::dashboard.pages.routes.update'))

@section('content')

    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            {!! Form::model($model,[
                                 'url'=> route('dashboard.pages.update',$model->id),
                                 'id'=>'updateForm',
                                'role'=>'form',
                                'method'=>'PUT',
                                'class'=>'forms-sample',
                                'files' => true
                                ])!!}
                            <div class="tab-content tab-content-vertical border p-3" id="v-tabContent"
                                 style="    border: none !important;">
                                <div class="tab-pane fade show active" id="v-general" role="tabpanel"
                                     aria-labelledby="v-general-tab">
                                    <h6 class="card-title">
                                        {{ __('apps::dashboard.homes.form.tabs.general') }}
                                    </h6>

                                    @include('page::dashboard.pages.form')

                                </div>
                            </div>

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
