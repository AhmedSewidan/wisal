@extends('apps::dashboard.layouts.app', ['breadcrumb' => [
     url(route('dashboard.customsections.index')) =>  __('apps::dashboard.index.title'),
     route('dashboard.customsectionvalues.index').'?custom_section_id='.$section->id => __('Frontend Blocks contents'),
     '' =>  'update',
]])
@section('title', 'update')
@section('content')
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
                                         'url'=> route('dashboard.customsectionvalues.update',$model->id),
                                         'id'=>'updateForm',
                                        'role'=>'form',
                                        'method'=>'PUT',
                                        'class'=>'forms-sample',
                                        'files' => true
                                        ])!!}

                                    @include('apps::dashboard.customsectionvalues.form')

                                    @include('apps::dashboard.layouts._ajax-msg')
                                    <button type="submit" id="submit" class="btn btn-primary mr-2">
                                        {{__('apps::dashboard.buttons.edit')}}
                                    </button>
                                    
                                    @php
                                        $pageId = optional(optional(optional(optional($model->section)->parent)->pages())->first())->id ??
                                            optional(optional(optional($model->section)->pages())->first())->id
                                    @endphp
                                    @if ($pageId)
                                        
                                        <a href="{{ route("dashboard.pages.manage.content", $pageId )}}" class="btn btn-warning mr-2">
                                            العودة لإدارة محتوي الصفحة
                                        </a>
                                    @endif
                                    {!! Form::close()!!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
