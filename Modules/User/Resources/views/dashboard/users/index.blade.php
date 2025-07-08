@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
     url(route('dashboard.home')) =>  __('apps::dashboard.index.title'),
     '' =>  __('user::dashboard.users.index.title'),
]])
@section('title', __('user::dashboard.users.index.title'))
@section('content')

    
<livewire:datatable-filter>
        
</livewire:datatable-filter>
<div class="col-md-6 col-lg-4 mb-3">
    <div class="card h-100">
    </div>
  </div>
  <livewire:datatable :controller="$currentController" :addnewstatus="auth()->user()->can('add_users')" />

@stop