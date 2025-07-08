
@push('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

<div>
    <livewire:apps::dashboard.components.livewire.statistics.dashboard-header />
    <div class="row">
        <livewire:apps::dashboard.components.livewire.statistics.requests />
        {{-- <livewire:apps::dashboard.components.livewire.statistics.most-selling-courses /> --}}
    </div>
</div>
@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        var daysInMonth = new Date().getDate();
        var labels = [];
        for (let index = 1; index < daysInMonth+1; index++) {
            labels.push(index);
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.0/jquery.waypoints.min.js"></script>

    @include('apps::dashboard.js.list-scripts')
@stop