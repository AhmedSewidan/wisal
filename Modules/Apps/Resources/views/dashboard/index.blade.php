@extends('apps::dashboard.layouts.app')

@section('title', __('apps::dashboard.home.title'))
@section('content')

    <div class="row d-flex flex-stack justify-content-between mb-3">
        <div class="col-xl-5 mb-4">
            <div class="page-title d-flex flex-wrap me-3">
                <h1 class="page-heading d-flex text-dark fw-bold fs-3 my-0">
                    @lang('Welcome') {{ Auth::user()->name }}
                    <img src="/admin/assets/img/avatars/wave.png" style="width: 35px;height:35px;margin-right:10px">
                </h1>
            </div>
        </div>
        @can('statistics')
            <livewire:apps::dashboard.components.livewire.statistics.filter />
        @endcan
    </div>

    @can('statistics')
        @include('apps::dashboard.statistics')
    @endcan
@stop
