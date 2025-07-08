@extends('apps::dashboard.layouts.app', [
    'breadcrumb' => [
        url(route('dashboard.home')) => __('apps::dashboard.index.title'),
        '' => __('Mobile versions'),
    ],
])
@section('title', __('Mobile versions'))
@section('content')


    <livewire:datatable-filter>

    </livewire:datatable-filter>
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
        </div>
    </div>
    <livewire:datatable :controller="$currentController" :addnewstatus="auth()->user()->can('add_mobile-versions')" />

@stop
