
@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
     url(route('dashboard.home')) =>  __('apps::dashboard.index.title'),
     '' =>  __('area::dashboard.countries.routes.index'),
]])
@section('title', __('area::dashboard.countries.routes.index'))
@section('content')

    <livewire:datatable-filter>
        
    </livewire:datatable-filter>
                     
    <livewire:datatable :controller="$currentController"/>
@stop
