@extends('apps::dashboard.layouts.app', [
    'breadcrumb' => [
        url(route('dashboard.home')) => __('apps::dashboard.index.title'),
        '' => __('authorization::dashboard.roles.routes.index'),
    ],
])
@section('title', __('authorization::dashboard.roles.routes.index'))
@section('content')

    <livewire:datatable-filter>

    </livewire:datatable-filter>

    <livewire:datatable :controller="$currentController" :addnewstatus="auth()->user()->can('add_roles')" />
@stop
