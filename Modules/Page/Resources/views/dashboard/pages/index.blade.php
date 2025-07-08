@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
     url(route('dashboard.home')) =>  __('apps::dashboard.index.title'),
     '' =>  __('page::dashboard.pages.routes.index'),
]])
@section('title', __('page::dashboard.pages.routes.index'))
@section('content')

    <livewire:datatable-filter>
        
    </livewire:datatable-filter>
                     
    <livewire:datatable :controller="$currentController"/>
@stop

@push('scripts')

@endpush
