@extends('apps::dashboard.layouts.app', [
    'breadcrumb' => [
        url(route('dashboard.home')) => __('apps::dashboard.index.title'),
        url(route('dashboard.categories.index')) => __('Categories'),
        '' => __('Edit Category'),
    ],
])
@section('title', __('Edit Category'))
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            {!! Form::model($model, [
                                'url' => route('dashboard.categories.update', $model->id),
                                'id' => 'updateForm',
                                'role' => 'form',
                                'method' => 'PUT',
                                'class' => 'forms-sample',
                                'files' => true,
                            ]) !!}
                            <div class="tab-content tab-content-vertical border p-3" id="v-tabContent"
                                style="    border: none !important;">
                                <div class="tab-pane fade show active" id="v-general" role="tabpanel"
                                    aria-labelledby="v-general-tab">

                                    @include('category::dashboard.categories.form')
                                </div>
                            </div>

                            @include('apps::dashboard.layouts._ajax-msg')
                            <button type="submit" id="submit" class="btn btn-primary mr-2">
                                {{ __('apps::dashboard.buttons.edit') }}
                            </button>
                            {!! Form::close() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
