@extends('apps::dashboard.layouts.app', [
    'breadcrumb' => [
        url(route('dashboard.home')) => __('apps::dashboard.index.title'),
        '' => __('Requests'),
    ],
])
@section('title', __('Requests'))
@section('content')

    <livewire:datatable-filter :showDeleted="false" :showStatus="false">
        {{-- <div class="mb-3">
            <label for="status" class="form-label">@lang("Request Status")</label>
            <select id="status" wire:model="req.requestStatus" class="form-select">
                <option value="">@lang("All Statuses")</option>
                @foreach(\Modules\Catalog\Enums\ClientRequestStatus::cases() as $status)
                    <option value="{{ $status->value }}">
                        {{ \Modules\Catalog\Enums\ClientRequestStatus::label($status) }}
                    </option>
                @endforeach
            </select>
        </div> --}}
    </livewire:datatable-filter >
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
        </div>
    </div>
    <livewire:datatable :controller="$currentController" :deleteAllStatus="false" :addnewstatus="false" />
@stop
