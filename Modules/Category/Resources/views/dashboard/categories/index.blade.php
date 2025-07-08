@extends('apps::dashboard.layouts.app', [
    'breadcrumb' => [
        url(route('dashboard.home')) => __('apps::dashboard.index.title'),
        '' => __('Categories'),
    ],
])
@section('title', __('Categories'))
@section('content')

  <div class="card" style="padding: 10px 20px;">
    <livewire:category::dashboard.category-component />
  </div>
@stop
