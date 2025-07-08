@extends('apps::dashboard.layouts.app', [
    'breadcrumb' => [
        url(route('dashboard.home')) => __('apps::dashboard.index.title'),
        '' => __('Messages'),
    ],
])
@section('title', __('Messages'))
@section('content')

    <livewire:datatable-filter :showDeleted="false" :showStatus="false">

    </livewire:datatable-filter>

    <livewire:catalog::livewire.dashboard.messages-header />
    <livewire:catalog::livewire.dashboard.messages-cards :controller="$currentController" />
@stop
