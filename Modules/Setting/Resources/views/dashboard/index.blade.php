@extends('apps::dashboard.layouts.app', [
    'breadcrumb' => [
        url(route('dashboard.home')) => __('apps::dashboard.index.title'),
        '' => __('setting::dashboard.settings.routes.index'),
    ],
])
@section('title', __('setting::dashboard.settings.routes.index'))
@section('content')
    <div class="page-content-wrapper">
        <div class="page-content">
            <br>
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-3 d-md-block">
                            <div class="card">
                                <div class="card-body">
                                    <div id="external-events" class="external-events">
                                        <div class="nav nav-tabs nav-tabs-vertical" id="v-tab" role="tablist"
                                            aria-orientation="vertical">
                                            <a class="nav-link active" id="v-app-tab" data-toggle="pill" href="#v-app"
                                                role="tab" aria-controls="v-app" aria-selected="false">
                                                {{ __('setting::dashboard.settings.form.tabs.app') }}
                                            </a>
                                            {{-- <a class="nav-link" id="v-logo-tab" data-toggle="pill" href="#v-logo" role="tab"
                                            aria-controls="v-logo" aria-selected="false">
                                            @lang("Site logo")
                                        </a>
                                        <a class="nav-link" id="v-course-tab" data-toggle="pill" href="#v-course" role="tab"
                                            aria-controls="v-course" aria-selected="false">
                                            @lang("Course settings")
                                        </a>
                                        <a class="nav-link" id="v-watch-tab" data-toggle="pill" href="#v-watch" role="tab"
                                            aria-controls="v-watch" aria-selected="false">
                                            @lang("Watch settings")
                                        </a>
                                        <a class="nav-link" id="v-auth-tab" data-toggle="pill" href="#v-auth" role="tab"
                                            aria-controls="v-auth" aria-selected="false">
                                            @lang("Auth settings")
                                        </a>
                                        <a class="nav-link" id="protection-settings-tab" data-toggle="pill" href="#protection-settings" role="tab"
                                            aria-controls="protection-settings" aria-selected="false">
                                            @lang("Protection settings")
                                        </a>
                                        <a class="nav-link" id="app-style-tab" data-toggle="pill" href="#app-style" role="tab"
                                            aria-controls="app-style" aria-selected="false">
                                            @lang("App style")
                                        </a>
                                        <a class="nav-link" id="landingpage-tab" data-toggle="pill" href="#landingpage" role="tab"
                                            aria-controls="landingpage" aria-selected="false">
                                            @lang("Landing page")
                                        </a>
                                        <a class="nav-link" id="v-other-tab" data-toggle="pill" href="#v-other"
                                            role="tab" aria-controls="v-other" aria-selected="false">
                                            {{ __('setting::dashboard.settings.form.tabs.other') }}
                                        </a> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-9">
                            <div class="card">
                                <div class="card-body">
                                    {!! Form::open([
                                        'url' => route('dashboard.setting.update'),
                                        'id' => 'updateForm',
                                        'role' => 'form',
                                        'page' => 'form',
                                        'class' => 'form-horizontal form-row-seperated',
                                        'method' => 'POST',
                                        'files' => true,
                                    ]) !!}
                                    <div class="tab-content tab-content-vertical border p-3" id="v-tabContent"
                                        style="    border: none !important;">

                                        @include('setting::dashboard.tabs.app')
                                        {{-- @include('setting::dashboard.tabs.logo')
                                    @include('setting::dashboard.tabs.course')
                                    @include('setting::dashboard.tabs.watch')
                                    @include('setting::dashboard.tabs.auth')
                                    @include('setting::dashboard.tabs.protection-settings')
                                    @include('setting::dashboard.tabs.app-style')
                                    @include('setting::dashboard.tabs.landingpage')
                                    @include('setting::dashboard.tabs.other') --}}

                                    </div>


                                    {{-- PAGE ACTION --}}
                                    <div class="col-md-12">
                                        <div class="form-actions">
                                            @include('apps::dashboard.layouts._ajax-msg')
                                            <div class="form-group">
                                                <button type="submit" id="submit" class="btn btn-primary">
                                                    {{ __('apps::dashboard.buttons.edit') }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
