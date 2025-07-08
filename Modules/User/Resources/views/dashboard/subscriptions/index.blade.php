@extends('apps::dashboard.layouts.app', [
    'breadcrumb' => [
        url(route('dashboard.home')) => __('apps::dashboard.index.title'),
        '' => __('Requests to join packages'),
    ],
])
@section('title', __('Requests to join packages'))
@section('content')

    <livewire:datatable-filter>
    </livewire:datatable-filter>
    
    <livewire:datatable :deleteAllStatus="false" :controller="$currentController" :addnewstatus="false" />

@stop
