@extends('apps::dashboard.layouts.app', [
    'breadcrumb' => [
        url(route('dashboard.home')) => __('apps::dashboard.index.title'),
        '' => __('Packages'),
    ],
])
@section('title', __('Packages'))
@section('content')

    <livewire:datatable-filter>

    </livewire:datatable-filter>
    <livewire:datatable :controller="$currentController" :addnewstatus="auth()->user()->can('add_packages')" />
@stop
