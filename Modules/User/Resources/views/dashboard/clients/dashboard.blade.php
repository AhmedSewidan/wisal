@extends('apps::dashboard.layouts.app' , ['breadcrumb' => [
url(route('dashboard.home')) => __('apps::dashboard.index.title'),
'' => __('user::dashboard.clients.routes.dashboard'),
]])
@section('title', __('user::dashboard.clients.routes.dashboard'))
@section('content')
<style>
    .alert-success {
        background-color: rgba(5, 163, 74, .1);
        border-color: rgba(5, 163, 74, .2);
        color: #048a3f;
    }

    .alert-info {
        background-color: rgba(102, 209, 209, .1);
        border-color: rgba(102, 209, 209, .2);
        color: #52cbcb;
    }

    .alert-danger {
        background-color: rgba(255, 51, 102, .1);
        border-color: rgba(255, 51, 102, .2);
        color: #ff1a53;
    }

    .badge-info {
        background-color: rgba(102, 209, 209, .1);
        border-color: rgba(102, 209, 209, .2);
        color: #52cbcb;
    }
</style>
<div class="page-content-wrapper">
    {{-- <ol class="clientse">
        @foreach ($clients->where('first_login', 1) as $client)
        <li data-client="{{ $client->id }}">{{ $client->name }}</li>
        @endforeach
    </ol> --}}
    <div class="col-md-6">
        <div class="btn-group">
            <a href="{{ url(route('dashboard.clients.create')) }}" class="btn btn-primary m-3">
                <i class="fa fa-plus"></i> {{__('apps::dashboard.buttons.add_new')}}
            </a>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-4">
            <div class="row px-2">
                <div class="alert alert-success col-lg-12 text-center actieve-clients" role="alert">
                    {{__('apps::dashboard.datatable.active')}} <strong> ( {{ $clients->where('status', 1)->count() ?? 0 }} ) </strong>
                </div>
                @if(!empty($clients) && $clients->count())
                @foreach ($clients->where('activation', 'active')->take(4) as $client)
                <div class="col-lg-12">
                    <div class="grid-margin stretch-card">
                        <div class="card">
                            <div class="card-header text-center">
                                <strong> # {{ $client->id ?? '0'}}</strong>
                                <strong>
                                    @if ($client->activation == "active")
                                    <span class="badge badge-success">
                                        {{__('apps::dashboard.datatable.active')}} </span>
                                    @else
                                    <span class="badge badge-danger">
                                        {{__('apps::dashboard.datatable.unactive')}} </span>
                                    @endif
                                </strong>
                            </div>
                            <div class="card-body d-flex flex-column align-items-center p-1">
                                <h5 class=" mb-2 pb-2 border-bottom"> {{$client->name ?? ''}}
                                    <span class="text-muted"> (
                                        {{$client->mobile ?? ''}} )</span>
                                </h5>
                                <h5 class=" mb-2 pb-2 border-bottom"> {{$client->email ?? ''}}</h5>

                                <div class="row">
                                    <div class="col-xs-6 text-center m-4"><strong>
                                            <a href="{{ route('dashboard.clients.show' , $client->id )}}"
                                                class="btn btn-primary text-white"><i class="fa fa-eye"></i>
                                                {{__('user::dashboard.clients.general.show')}}</a>
                                        </strong>
                                    </div>
                                    <div class="col-xs-6 text-center m-4"><strong>
                                            <a href="{{ route('dashboard.clients.switch' ,['id' => $client->id, 'action' => $client->activation == 'active' ? 'deactivate':'active' ] )}}"
                                                class="">
                                                @if ($client->activation == "active")
                                                <span class="btn btn-danger text-white"><i class="fa fa-user-times"
                                                        aria-hidden="true"></i>
                                                    {{__('user::dashboard.clients.general.block')}} </span>
                                                @else
                                                <span class="btn btn-success text-white">
                                                    {{__('user::dashboard.clients.general.active')}}</span>
                                                @endif</a>
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-center">
                                <p class="mt-2">{{__('user::dashboard.clients.datatable.created_at')}} :
                                    {{$client->created_at ?? ''}} </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @else
                <div class="grid-margin stretch-card  col-lg-12">
                    <div class="card">
                        <div class="card-body d-flex flex-column align-items-center">
                            There are no Actieve Clients
                        </div>
                    </div>
                </div>
                @endif
            </div>
            <div class="card-footer text-center d-flex flex-column align-items-center">
                {{-- {!! $clients->links() !!} --}}
            </div>
        </div>
        <div class="col-lg-4" style="border-right: 1px solid #172340;">
            <div class="row px-2">
                <div class="alert alert-danger text-center col-lg-12 deactive-clients" role="alert">
                    {{__('apps::dashboard.datatable.unactive')}} <strong>( {{ $clients->where('status', 0)->count() ?? 0 }} )</strong>
                </div>
                @if(!empty($clients) && $clients->count())
                @foreach ($clients->where('activation', 'deactivate')->take(4) as $client)
                <div class="col-lg-12">
                    <div class="grid-margin stretch-card">
                        <div class="card">
                            <div class="card-header text-center">
                                <strong> # {{ $client->id ?? '0'}}</strong>
                                <strong>
                                    @if ($client->activation == "active")
                                    <span class="badge badge-success">
                                        {{__('apps::dashboard.datatable.active')}} </span>
                                    @else
                                    <span class="badge badge-danger">
                                        {{__('apps::dashboard.datatable.unactive')}} </span>
                                    @endif
                                </strong>
                            </div>
                            <div class="card-body d-flex flex-column align-items-center p-1">
                                <h5 class=" mb-2 pb-2 border-bottom"> {{$client->name ?? ''}}
                                    <span class="text-muted"> (
                                        {{$client->mobile ?? ''}} )</span>
                                </h5>
                                <h5 class=" mb-2 pb-2 border-bottom"> {{$client->email ?? ''}}</h5>

                                <div class="row">
                                    <div class="col-xs-6 text-center m-4"><strong>
                                            <a href="{{ route('dashboard.clients.show' , $client->id )}}"
                                                class="btn btn-primary text-white"><i class="fa fa-eye"></i>
                                                {{__('user::dashboard.clients.general.show')}}</a>
                                        </strong>
                                    </div>
                                    <div class="col-xs-6 text-center m-4"><strong>
                                            <a href="{{ route('dashboard.clients.switch' ,['id' => $client->id, 'action' => $client->activation == 'active' ? 'deactivate':'active' ] )}}"
                                                class="">
                                                @if ($client->activation == "active")
                                                <span class="btn btn-danger text-white"><i class="fa fa-user-times"
                                                        aria-hidden="true"></i>
                                                    {{__('user::dashboard.clients.general.block')}} </span>
                                                @else
                                                <span class="btn btn-success text-white">
                                                    {{__('user::dashboard.clients.general.active')}}</span>
                                                @endif</a>
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-center">
                                <p class="mt-2">{{__('user::dashboard.clients.datatable.created_at')}} :
                                    {{$client->created_at ?? ''}} </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @else
                <div class="grid-margin stretch-card col-lg-12">
                    <div class="card">
                        <div class="card-body d-flex flex-column align-items-center">
                            There are no Deactieve Clients
                        </div>
                    </div>
                </div>
                @endif
            </div>
            <div class="card-footer text-center d-flex flex-column align-items-center">
                {{-- {!! $clients->links() !!} --}}
            </div>
        </div>
        <div class="col-lg-4" style="border-right: 1px solid #172340;">
            <div class="row px-2">
                <div class="alert alert-info text-center col-lg-12 clients" role="alert">
                    First Login Clients <strong>( {{ $clients->where('first_login', 1)->count() ?? 0 }} ) </strong> Can
                    Be Actieve or Deactieve
                </div>
                @if(!empty($clients) && $clients->count())
                @foreach ($clients->where('activation', 'pending')->take(4) as $client)
                <div class="col-lg-12 ">
                    <div class="grid-margin stretch-card">
                        <div class="card">
                            <div class="card-header text-center">
                                <strong> # {{ $client->id ?? '0'}}</strong>
                                <strong>
                                    @if ($client->activation == "active")
                                    <span class="badge badge-success">
                                        {{__('apps::dashboard.datatable.active')}} </span>
                                    @else
                                    <span class="badge badge-danger">
                                        {{__('apps::dashboard.datatable.unactive')}} </span>
                                    @endif
                                </strong>
                            </div>
                            <div class="card-body d-flex flex-column align-items-center p-1">
                                <h5 class=" mb-2 pb-2 border-bottom"> {{$client->name ?? ''}}
                                    <span class="text-muted"> (
                                        {{$client->mobile ?? ''}} )</span>
                                </h5>
                                <h5 class=" mb-2 pb-2 border-bottom"> {{$client->email ?? ''}}</h5>

                                <div class="row">
                                    <div class="col-xs-6 text-center m-4"><strong>
                                            <a href="{{ route('dashboard.clients.show' , $client->id )}}"
                                                class="btn btn-primary text-white"><i class="fa fa-eye"></i>
                                                {{__('user::dashboard.clients.general.show')}}</a>
                                        </strong>
                                    </div>
                                    <div class="col-xs-6 text-center m-4"><strong>
                                            <a href="{{ route('dashboard.clients.switch' ,['id' => $client->id, 'action' => $client->activation == 'active' ? 'deactivate':'active' ] )}}"
                                                class="">
                                                @if ($client->activation == "active")
                                                <span class="btn btn-danger text-white"><i class="fa fa-user-times"
                                                        aria-hidden="true"></i>
                                                    {{__('user::dashboard.clients.general.block')}} </span>
                                                @else
                                                <span class="btn btn-success text-white">
                                                    {{__('user::dashboard.clients.general.active')}}</span>
                                                @endif</a>
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-center">
                                <p class="mt-2">{{__('user::dashboard.clients.datatable.created_at')}} :
                                    {{$client->created_at ?? ''}} </p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @else
                <div class="grid-margin stretch-card col-lg-12 ">
                    <div class="card">
                        <div class="card-body d-flex flex-column align-items-center">
                            There are no First Login Clients
                        </div>
                    </div>
                </div>
                @endif
            </div>
            <div class="card-footer text-center d-flex flex-column align-items-center">
                {{-- {!! $clients->links() !!} --}}
            </div>
        </div>

    </div>
</div>
@stop