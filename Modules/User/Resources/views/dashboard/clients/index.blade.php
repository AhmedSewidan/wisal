@extends('apps::dashboard.layouts.app', [
    'breadcrumb' => [
        url(route('dashboard.home')) => __('apps::dashboard.index.title'),
        '' => __('Clients'),
    ],
])
@section('title', __('Clients'))
@section('content')
    <livewire:datatable-filter></livewire:datatable-filter>
    <livewire:datatable :controller="$currentController" :addnewstatus="auth()->user()->can('add_clients')" />
@stop
