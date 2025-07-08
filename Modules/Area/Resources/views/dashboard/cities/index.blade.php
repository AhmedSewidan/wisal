@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
     url(route('dashboard.home')) =>  __('apps::dashboard.index.title'),
     route('dashboard.countries.index') =>  __('area::dashboard.countries.routes.index'),
     '' =>  __('area::dashboard.cities.routes.index') . " {$country?->title}",
]])
@section('title', __('area::dashboard.cities.routes.index') . " {$country?->title}")
@section('content')

    <livewire:datatable-filter>
        
    </livewire:datatable-filter>
                     
    <livewire:datatable :controller="$currentController"/>
@stop

@push('scripts')

@endpush
